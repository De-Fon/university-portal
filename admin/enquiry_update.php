<?php declare(strict_types=1);
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/enquiries.php');
}

if (!verify_csrf_token()) {
    http_response_code(403);
    exit('Invalid security token. Please go back and try again.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? '');

$allowed_statuses = ['New', 'In Progress', 'Resolved'];

if (!$id || !in_array($status, $allowed_statuses, true)) {
    redirect('admin/enquiries.php');
}

$stmt = $pdo->prepare("
    UPDATE enquiries
    SET status = :status
    WHERE id = :id
");

$stmt->execute([
    'status' => $status,
    'id' => $id
]);

redirect('admin/enquiries.php');
