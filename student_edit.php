<?php
require_once __DIR__ . '/includes/auth.php';

require_admin();

$studentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$studentId || $studentId < 1) {
    set_flash('error', 'Invalid student record.');
    redirect('/students.php');
}

$stmt = $pdo->prepare(
    "SELECT
        s.id,
        s.user_id,
        s.programme_id,
        s.admission_number,
        s.first_name,
        s.last_name,
        s.phone,
        s.year_of_study,
        u.full_name,
        u.email
     FROM students s
     INNER JOIN users u ON u.id = s.user_id
     WHERE s.id = ?
     LIMIT 1"
);

$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', 'Student record not found.');
    redirect('/students.php');
}

$programmes = $pdo->query(
    "SELECT id, programme_name
     FROM programmes
     ORDER BY programme_name ASC"
)->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $admissionNumber = trim($_POST['admission_number'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $programmeId = filter_input(INPUT_POST, 'programme_id', FILTER_VALIDATE_INT);
    $yearOfStudy = filter_input(INPUT_POST, 'year_of_study', FILTER_VALIDATE_INT);

    if ($fullName === '' || strlen($fullName) < 3) {
        $errors[] = "Enter the student's full name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($admissionNumber === '') {
        $errors[] = 'Admission number is required.';
    }

    if ($firstName === '' || $lastName === '') {
        $errors[] = 'First name and last name are required.';
    }

    if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = 'Enter a valid phone number.';
    }

    if (!$programmeId || $programmeId < 1) {
        $errors[] = 'Select a valid programme.';
    }

    if (!$yearOfStudy || $yearOfStudy < 1 || $yearOfStudy > 10) {
        $errors[] = 'Enter a valid year of study.';
    }

    $programmeCheck = $pdo->prepare(
        "SELECT id FROM programmes WHERE id = ? LIMIT 1"
    );
    $programmeCheck->execute([$programmeId]);

    if (!$programmeCheck->fetch()) {
        $errors[] = 'The selected programme does not exist.';
    }

    $emailCheck = $pdo->prepare(
        "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1"
    );
    $emailCheck->execute([$email, $student['user_id']]);

    if ($emailCheck->fetch()) {
        $errors[] = 'That email address is already in use.';
    }

    $admissionCheck = $pdo->prepare(
        "SELECT id FROM students WHERE admission_number = ? AND id != ? LIMIT 1"
    );
    $admissionCheck->execute([$admissionNumber, $studentId]);

    if ($admissionCheck->fetch()) {
        $errors[] = 'That admission number already exists.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $updateUser = $pdo->prepare(
                "UPDATE users
                 SET full_name = ?, email = ?
                 WHERE id = ?"
            );

            $updateUser->execute([
                $fullName,
                $email,
                $student['user_id']
            ]);

            $updateStudent = $pdo->prepare(
                "UPDATE students
                 SET
                    programme_id = ?,
                    admission_number = ?,
                    first_name = ?,
                    last_name = ?,
                    phone = ?,
                    year_of_study = ?
                 WHERE id = ?"
            );

            $updateStudent->execute([
                $programmeId,
                $admissionNumber,
                $firstName,
                $lastName,
                $phone !== '' ? $phone : null,
                $yearOfStudy,
                $studentId
            ]);

            $pdo->commit();

            set_flash('success', 'Student information updated successfully.');
            redirect('/students.php');

        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($exception->getMessage());
            $errors[] = 'Unable to update the student record. Please try again.';
        }
    }

    $student = array_merge($student, [
        'full_name' => $fullName,
        'email' => $email,
        'admission_number' => $admissionNumber,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'phone' => $phone,
        'programme_id' => $programmeId,
        'year_of_study' => $yearOfStudy
    ]);
}

$pageTitle = 'Edit Student';

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Edit Student</h1>
        <p>Update the student's personal and academic information.</p>
    </div>
</div>

<section class="section-sm">
    <div class="container">

        <div class="form-container">

            <h2>Student Details</h2>
            <p class="form-intro">
                Make the necessary changes and save the updated record.
            </p>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="full_name">Account Full Name</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?= e($student['full_name']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($student['email']) ?>"
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            value="<?= e($student['first_name']) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            value="<?= e($student['last_name']) ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="admission_number">Admission Number</label>
                    <input
                        type="text"
                        id="admission_number"
                        name="admission_number"
                        value="<?= e($student['admission_number']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="<?= e($student['phone'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="programme_id">Programme</label>

                    <select id="programme_id" name="programme_id" required>
                        <option value="">Select Programme</option>

                        <?php foreach ($programmes as $programme): ?>
                            <option
                                value="<?= (int) $programme['id'] ?>"
                                <?= (int) $student['programme_id'] === (int) $programme['id'] ? 'selected' : '' ?>
                            >
                                <?= e($programme['programme_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="year_of_study">Year of Study</label>

                    <select id="year_of_study" name="year_of_study" required>
                        <option value="">Select Year</option>

                        <?php for ($year = 1; $year <= 6; $year++): ?>
                            <option
                                value="<?= $year ?>"
                                <?= (int) $student['year_of_study'] === $year ? 'selected' : '' ?>
                            >
                                Year <?= $year ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Save Changes
                    </button>

                    <a href="<?= BASE_URL ?>/students.php" class="btn btn-outline">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>