
<?php

require_once __DIR__ . '/api-response.php';

requireApiPost();
$userId = requireApiLogin();
requireApiCsrf();

$data = getJsonInput();
$messageId = requirePositiveId($data['message_id'] ?? null);

$stmt = $conn->prepare(
    "SELECT m.id, m.content, c.title
     FROM messages m
     INNER JOIN conversations c ON c.id = m.conversation_id
     WHERE m.id = ?
       AND m.role = 'ai'
       AND c.user_id = ?
     LIMIT 1"
);

$stmt->bind_param('ii', $messageId, $userId);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    apiResponse(false, 'The answer could not be found.', [], 404);
}

$stmt = $conn->prepare(
    'SELECT id
     FROM learning_notes
     WHERE message_id = ?
     LIMIT 1'
);

$stmt->bind_param('i', $messageId);
$stmt->execute();

$existing = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($existing) {
    apiResponse(true, 'This answer is already saved as a note.', [
        'note_id' => (int) $existing['id'],
        'already_saved' => true
    ]);
}

$title = trim($row['title']);
$title = mb_substr($title, 0, 200, 'UTF-8');

$answer = $row['content'];

$plainText = trim(strip_tags($answer));
$summary = mb_substr($plainText, 0, 400, 'UTF-8');

$content = json_encode(
    [
        'format' => 'plain-text-v1',
        'text' => $answer
    ],
    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
);

if ($content === false) {
    apiResponse(false, 'The note could not be prepared.', [], 500);
}

$tag = 'General';

$stmt = $conn->prepare(
    'INSERT INTO learning_notes
        (user_id, message_id, title, tag, summary, content)
     VALUES (?, ?, ?, ?, ?, ?)'
);

if (!$stmt) {
    apiResponse(false, 'A database error occurred.', [], 500);
}

$stmt->bind_param(
    'iissss',
    $userId,
    $messageId,
    $title,
    $tag,
    $summary,
    $content
);

if (!$stmt->execute()) {
    if ($stmt->errno === 1062) {
        apiResponse(false, 'This answer is already saved.', [], 409);
    }

    error_log('Knovera save note error: ' . $stmt->error);
    apiResponse(false, 'Could not save this note.', [], 500);
}

$noteId = (int) $conn->insert_id;
$stmt->close();

apiResponse(true, 'Note saved successfully.', [
    'note_id' => $noteId,
    'title' => $title
]);
