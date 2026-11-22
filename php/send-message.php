
<?php

require_once __DIR__ . '/api-response.php';
require_once __DIR__ . '/ai.php';

requireApiPost();
$userId = requireApiLogin();
requireApiCsrf();

$data = getJsonInput();

$messageValue = $data['message'] ?? null;

if (!is_string($messageValue)) {
    apiResponse(false, 'Your message must be text.', [], 422);
}

$message = trim($messageValue);

$conversationId = $data['conversation_id'] ?? null;

if ($message === '') {
    apiResponse(false, 'Please enter a message.', [], 422);
}

if (mb_strlen($message, 'UTF-8') > 12000) {
    apiResponse(false, 'Your message is too long. Please shorten it.', [], 422);
}

if (
    $conversationId !== null &&
    $conversationId !== ''
) {
    $conversationId = requirePositiveId($conversationId);
    getOwnedConversation($conn, $conversationId, $userId);
} else {
    $conversationId = null;
}

$now = time();
$lastRequest = (int) ($_SESSION['last_ai_request'] ?? 0);

if ($now - $lastRequest < 3) {
    apiResponse(false, 'Please wait a moment before sending another message.', [], 429);
}

$contents = [];

if ($conversationId !== null) {
    $stmt = $conn->prepare(
        'SELECT m.role, m.content
         FROM messages m
         INNER JOIN conversations c
             ON c.id = m.conversation_id
         WHERE c.id = ? AND c.user_id = ?
         ORDER BY m.id ASC
         LIMIT 40'
    );

    if (!$stmt) {
        apiResponse(false, 'A database error occurred.', [], 500);
    }

    $stmt->bind_param('ii', $conversationId, $userId);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $contents[] = [
            'role' => $row['role'] === 'ai' ? 'model' : 'user',
            'parts' => [
                ['text' => $row['content']]
            ]
        ];
    }

    $stmt->close();
}

$contents[] = [
    'role' => 'user',
    'parts' => [
        ['text' => $message]
    ]
];

try {
    $answer = geminiGenerate(
        $contents,
        'You are Knovera, a helpful learning assistant. '
            . 'Explain ideas clearly in simple language. '
            . 'Use Markdown headings, paragraphs, lists and code blocks when useful. '
            . 'Do not claim that uncertain information is definitely true.'
    );
} catch (Throwable $error) {
    error_log('Knovera send-message error: ' . $error->getMessage());

    apiResponse(
        false,
        'Knovera could not generate an answer. Please try again.',
        [],
        502
    );
}

try {
    $conn->begin_transaction();

    if ($conversationId === null) {
        $title = mb_substr($message, 0, 200, 'UTF-8');

        $stmt = $conn->prepare(
            'INSERT INTO conversations (user_id, title)
             VALUES (?, ?)'
        );

        if (!$stmt) {
            throw new RuntimeException('Could not prepare conversation insert.');
        }

        $stmt->bind_param('is', $userId, $title);
        $stmt->execute();

        $conversationId = (int) $conn->insert_id;
        $stmt->close();
    }

    $stmt = $conn->prepare(
        'INSERT INTO messages (conversation_id, role, content)
         VALUES (?, ?, ?)'
    );

    if (!$stmt) {
        throw new RuntimeException('Could not prepare message insert.');
    }

    $role = 'user';
    $stmt->bind_param('iss', $conversationId, $role, $message);
    $stmt->execute();

    $userMessageId = (int) $conn->insert_id;

    $role = 'ai';
    $stmt->bind_param('iss', $conversationId, $role, $answer);
    $stmt->execute();

    $aiMessageId = (int) $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare(
        'UPDATE conversations
         SET updated_at = CURRENT_TIMESTAMP
         WHERE id = ? AND user_id = ?'
    );

    if (!$stmt) {
        throw new RuntimeException('Could not prepare conversation update.');
    }

    $stmt->bind_param('ii', $conversationId, $userId);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    $_SESSION['last_ai_request'] = $now;
} catch (Throwable $error) {
    $conn->rollback();

    error_log('Knovera message save error: ' . $error->getMessage());

    apiResponse(false, 'The answer was generated but could not be saved.', [], 500);
}

apiResponse(
    true,
    'Answer generated.',
    [
        'conversation_id' => $conversationId,
        'user_message_id' => $userMessageId,
        'ai_message_id' => $aiMessageId,
        'question' => $message,
        'answer' => $answer
    ]
);
