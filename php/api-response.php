
<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

function apiResponse(
    bool $success,
    string $message,
    array $data = [],
    int $status = 200
): void {
    http_response_code($status);

    echo json_encode(
        [
            'success' => $success,
            'message' => $message,
            'data' => $data
        ],
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

function requireApiLogin(): int
{
    if (empty($_SESSION['user_id'])) {
        apiResponse(false, 'Your session has expired. Please log in again.', [], 401);
    }

    return (int) $_SESSION['user_id'];
}

function requireApiPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        apiResponse(false, 'This request method is not allowed.', [], 405);
    }
}

function requireApiCsrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        apiResponse(false, 'Your security token is invalid. Refresh the page and try again.', [], 403);
    }
}

function getJsonInput(): array
{
    $maxBytes = 64 * 1024;

    $raw = file_get_contents(
        'php://input',
        false,
        null,
        0,
        $maxBytes + 1
    );

    if ($raw === false || $raw === '') {
        apiResponse(false, 'The request body is empty.', [], 400);
    }

    if (strlen($raw) > $maxBytes) {
        apiResponse(false, 'The request is too large.', [], 413);
    }

    $data = json_decode($raw, true);

    if (!is_array($data)) {
        apiResponse(false, 'The request data is invalid.', [], 400);
    }

    return $data;
}

function requirePositiveId($value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        apiResponse(false, 'The requested item is invalid.', [], 400);
    }

    return (int) $id;
}

function getOwnedConversation(
    mysqli $conn,
    int $conversationId,
    int $userId
): array {
    $stmt = $conn->prepare(
        'SELECT id, title
         FROM conversations
         WHERE id = ? AND user_id = ?
         LIMIT 1'
    );

    if (!$stmt) {
        apiResponse(false, 'A database error occurred.', [], 500);
    }

    $stmt->bind_param('ii', $conversationId, $userId);
    $stmt->execute();

    $result = $stmt->get_result();
    $conversation = $result->fetch_assoc();

    $stmt->close();

    if (!$conversation) {
        apiResponse(false, 'Conversation not found.', [], 404);
    }

    return $conversation;
}
