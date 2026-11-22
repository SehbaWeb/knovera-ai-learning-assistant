
<?php

require_once __DIR__ . '/api-response.php';

$userId = requireApiLogin();

$conversationId = requirePositiveId(
    $_GET['conversation_id'] ?? null
);

getOwnedConversation($conn, $conversationId, $userId);

$stmt = $conn->prepare(
    'SELECT id, role, content, created_at
     FROM messages
     WHERE conversation_id = ?
     ORDER BY id ASC'
);

if (!$stmt) {
    apiResponse(false, 'A database error occurred.', [], 500);
}

$stmt->bind_param('i', $conversationId);
$stmt->execute();

$result = $stmt->get_result();
$messages = [];

while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

$stmt->close();

apiResponse(true, 'Messages loaded.', [
    'messages' => $messages
]);
