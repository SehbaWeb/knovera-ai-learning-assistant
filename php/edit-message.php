
<?php

require_once __DIR__ . '/api-response.php';
require_once __DIR__ . '/ai.php';

requireApiPost();
$userId = requireApiLogin();
requireApiCsrf();

$data = getJsonInput();

$messageId = requirePositiveId($data['message_id'] ?? null);

$messageValue = $data['message'] ?? null;

if (!is_string($messageValue)) {
    apiResponse(false, 'Your message must be text.', [], 422);
}

$newText = trim($messageValue);

if ($newText === '' || mb_strlen($newText, 'UTF-8') > 12000) {
    apiResponse(false, 'Enter a valid message of no more than 12,000 characters.', [], 422);
}

$stmt = $conn->prepare(
    "SELECT m.id, m.conversation_id
     FROM messages m
     INNER JOIN conversations c
         ON c.id = m.conversation_id
     WHERE m.id = ?
       AND m.role = 'user'
       AND c.user_id = ?
     LIMIT 1"
);

if (!$stmt) {
    apiResponse(false, 'A database error occurred.', [], 500);
}

$stmt->bind_param('ii', $messageId, $userId);
$stmt->execute();

$target = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$target) {
    apiResponse(false, 'Message not found.', [], 404);
}

$conversationId = (int) $target['conversation_id'];

getOwnedConversation($conn, $conversationId, $userId);

$stmt = $conn->prepare(
    'SELECT role, content
     FROM messages
     WHERE conversation_id = ? AND id < ?
     ORDER BY id ASC
     LIMIT 40'
);

$stmt->bind_param('ii', $conversationId, $messageId);
$stmt->execute();

$result = $stmt->get_result();
$contents = [];

while ($row = $result->fetch_assoc()) {
    $contents[] = [
        'role' => $row['role'] === 'ai' ? 'model' : 'user',
        'parts' => [['text' => $row['content']]]
    ];
}

$stmt->close();

$contents[] = [
    'role' => 'user',
    'parts' => [['text' => $newText]]
];

try {
    $answer = geminiGenerate(
        $contents,
        'You are Knovera, a helpful learning assistant. '
            . 'Explain ideas clearly in simple language. '
            . 'Use Markdown formatting when useful.'
    );
} catch (Throwable $error) {
    error_log('Knovera edit error: ' . $error->getMessage());
    apiResponse(false, 'Could not regenerate the answer.', [], 502);
}

try {
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        'DELETE FROM messages
         WHERE conversation_id = ? AND id > ?'
    );

    $stmt->bind_param('ii', $conversationId, $messageId);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare(
        'UPDATE messages
         SET content = ?
         WHERE id = ?'
    );

    $stmt->bind_param('si', $newText, $messageId);
    $stmt->execute();
    $stmt->close();

    $role = 'ai';

    $stmt = $conn->prepare(
        'INSERT INTO messages (conversation_id, role, content)
         VALUES (?, ?, ?)'
    );

    $stmt->bind_param('iss', $conversationId, $role, $answer);
    $stmt->execute();

    $aiMessageId = (int) $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare(
        'UPDATE conversations
         SET updated_at = CURRENT_TIMESTAMP
         WHERE id = ? AND user_id = ?'
    );

    $stmt->bind_param('ii', $conversationId, $userId);
    $stmt->execute();
    $stmt->close();

    $conn->commit();
} catch (Throwable $error) {
    $conn->rollback();
    error_log('Knovera edit save error: ' . $error->getMessage());
    apiResponse(false, 'The edited answer could not be saved.', [], 500);
}

apiResponse(true, 'Message updated.', [
    'conversation_id' => $conversationId,
    'message_id' => $messageId,
    'ai_message_id' => $aiMessageId,
    'question' => $newText,
    'answer' => $answer
]);
