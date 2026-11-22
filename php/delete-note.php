<?php

require_once __DIR__ . '/api-response.php';

requireApiPost();

$userId = requireApiLogin();

requireApiCsrf();

$data = getJsonInput();

$noteId = requirePositiveId($data['note_id'] ?? null);

$stmt = $conn->prepare(
    'DELETE FROM learning_notes
     WHERE id = ? AND user_id = ?'
);

if (!$stmt) {
    error_log('Knovera delete note prepare error: ' . $conn->error);
    apiResponse(false, 'A database error occurred.', [], 500);
}

$stmt->bind_param('ii', $noteId, $userId);

if (!$stmt->execute()) {
    error_log('Knovera delete note error: ' . $stmt->error);
    $stmt->close();

    apiResponse(false, 'Could not delete this note.', [], 500);
}

$deleted = $stmt->affected_rows;

$stmt->close();

if ($deleted !== 1) {
    apiResponse(false, 'Note not found.', [], 404);
}

apiResponse(true, 'Note deleted successfully.', [
    'note_id' => $noteId
]);
