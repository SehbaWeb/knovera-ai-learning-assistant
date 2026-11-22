
<?php

require_once __DIR__ . '/api-response.php';

$userId = requireApiLogin();

$stmt = $conn->prepare(
    'SELECT id, title, updated_at
     FROM conversations
     WHERE user_id = ?
     ORDER BY updated_at DESC
     LIMIT 30'
);

if (!$stmt) {
    apiResponse(false, 'A database error occurred.', [], 500);
}

$stmt->bind_param('i', $userId);
$stmt->execute();

$result = $stmt->get_result();
$conversations = [];

while ($row = $result->fetch_assoc()) {
    $conversations[] = $row;
}

$stmt->close();

apiResponse(true, 'Conversations loaded.', [
    'conversations' => $conversations
]);
