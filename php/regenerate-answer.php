
<?php

require_once __DIR__ . '/api-response.php';
require_once __DIR__ . '/ai.php';

requireApiPost();
$userId = requireApiLogin();
requireApiCsrf();

$data = getJsonInput();
$aiMessageId = requirePositiveId($data['message_id'] ?? null);

$stmt = $conn->prepare(
    "SELECT m.id, m.conversation_id
     FROM messages m
     INNER JOIN conversations c ON c.id = m.conversation_id
     WHERE m.id = ?
       AND m.role = 'ai'
       AND c.user_id = ?
     LIMIT 1"
);

$stmt->bind_param('ii', $aiMessageId, $userId);
$stmt->execute();

$target = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$target) {
    apiResponse(false, 'Answer not found.', [], 404);
}

$conversationId = (int) $target['conversation_id'];

getOwnedConversation($conn, $conversationId, $userId);

$stmt = $conn->prepare(
    "SELECT id
     FROM messages
     WHERE conversation_id = ?
       AND role = 'user'
       AND id < ?
     ORDER BY id DESC
     LIMIT 1"
);

$stmt->bind_param('ii', $conversationId, $aiMessageId);
$stmt->execute();

$userRow = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$userRow) {
    apiResponse(false, 'The original question could not be found.', [], 404);
}

$userMessageId = (int) $userRow['id'];

$stmt = $conn->prepare(
    'SELECT role, content
     FROM messages
     WHERE conversation_id = ? AND id <= ?
     ORDER BY id ASC
     LIMIT 40'
);

$stmt->bind_param('ii', $conversationId, $userMessageId);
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

try {
    $answer = geminiGenerate(
        $contents,
        'You are Knovera, a helpful learning assistant. '
            . 'Explain ideas clearly in simple language. '
            . 'Use Markdown formatting when useful.'
    );
} catch (Throwable $error) {
    error_log('Knovera regenerate error: ' . $error->getMessage());
    apiResponse(false, 'Could not regenerate the answer.', [], 502);
}

$stmt = $conn->prepare(
    'UPDATE messages
     SET content = ?
     WHERE id = ? AND conversation_id = ?'
);

$stmt->bind_param('sii', $answer, $aiMessageId, $conversationId);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare(
    'UPDATE conversations
     SET updated_at = CURRENT_TIMESTAMP
     WHERE id = ? AND user_id = ?'
);

$stmt->bind_param('ii', $conversationId, $userId);
$stmt->execute();
$stmt->close();

apiResponse(true, 'Answer regenerated.', [
    'message_id' => $aiMessageId,
    'answer' => $answer
]);
