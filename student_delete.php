<?php
require_once __DIR__ . '/includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/students.php');
}

verify_csrf_token();

$studentId = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);

if (!$studentId || $studentId < 1) {
    set_flash('error', 'Invalid student record.');
    redirect('/students.php');
}

$stmt = $pdo->prepare(
    "SELECT user_id
     FROM students
     WHERE id = ?
     LIMIT 1"
);

$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', 'Student record not found.');
    redirect('/students.php');
}

try {
    /*
     * The user account is deleted.
     * The linked student record should be deleted automatically
     * through the database foreign key ON DELETE CASCADE.
     */
    $deleteUser = $pdo->prepare(
        "DELETE FROM users
         WHERE id = ?"
    );

    $deleteUser->execute([(int) $student['user_id']]);

    if ($deleteUser->rowCount() > 0) {
        set_flash('success', 'Student account deleted successfully.');
    } else {
        set_flash('error', 'The student account could not be deleted.');
    }

} catch (PDOException $exception) {
    error_log($exception->getMessage());

    set_flash(
        'error',
        'Unable to delete this student. Please check the database relationships.'
    );
}

redirect('/students.php');