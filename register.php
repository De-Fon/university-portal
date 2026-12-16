
<?php

require_once __DIR__ . '/includes/auth.php';

require_guest();

$page_title = 'Student Registration';

$errors = [];

$fullName = '';
$email = '';
$admissionNumber = '';
$firstName = '';
$lastName = '';
$programmeId = '';
$phone = '';
$yearOfStudy = '1';

$programmes = $pdo->query("
    SELECT id, programme_name
    FROM programmes
    ORDER BY programme_name
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf_token();

    $fullName = post_value('full_name');
    $email = post_value('email');
    $admissionNumber = post_value('admission_number');
    $firstName = post_value('first_name');
    $lastName = post_value('last_name');
    $programmeId = post_value('programme_id');
    $phone = post_value('phone');
    $yearOfStudy = post_value('year_of_study');

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || strlen($fullName) > 150) {
        $errors[] = 'Enter your full name.';
    }

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {
        $errors[] = 'Enter a valid email address.';
    }

    if (
        $admissionNumber === '' ||
        strlen($admissionNumber) > 50
    ) {
        $errors[] = 'Enter a valid admission number.';
    }

    if ($firstName === '' || strlen($firstName) > 80) {
        $errors[] = 'Enter your first name.';
    }

    if ($lastName === '' || strlen($lastName) > 80) {
        $errors[] = 'Enter your last name.';
    }

    if (!ctype_digit($programmeId)) {
        $errors[] = 'Select an academic programme.';
    }

    if (
        !ctype_digit($yearOfStudy) ||
        (int) $yearOfStudy < 1 ||
        (int) $yearOfStudy > 8
    ) {
        $errors[] = 'Select a valid year of study.';
    }

    if (strlen($phone) > 30) {
        $errors[] = 'Phone number is too long.';
    }

    if (!is_string($password) || strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {

        $check = $pdo->prepare("
            SELECT id
            FROM programmes
            WHERE id = ?
        ");

        $check->execute([(int) $programmeId]);

        if (!$check->fetch()) {
            $errors[] = 'The selected programme does not exist.';
        }
    }

    if (!$errors) {

        $check = $pdo->prepare("
            SELECT id
            FROM users
            WHERE email = ?
        ");

        $check->execute([$email]);

        if ($check->fetch()) {
            $errors[] = 'An account with this email already exists.';
        }

        $check = $pdo->prepare("
            SELECT id
            FROM students
            WHERE admission_number = ?
        ");

        $check->execute([$admissionNumber]);

        if ($check->fetch()) {
            $errors[] = 'This admission number is already registered.';
        }
    }

    if (!$errors) {

        try {

            $pdo->beginTransaction();

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare("
                INSERT INTO users
                (full_name, email, password, role)
                VALUES (?, ?, ?, 'student')
            ");

            $stmt->execute([
                $fullName,
                $email,
                $passwordHash
            ]);

            $userId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare("
                INSERT INTO students
                (
                    user_id,
                    programme_id,
                    admission_number,
                    first_name,
                    last_name,
                    phone,
                    year_of_study
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $userId,
                (int) $programmeId,
                $admissionNumber,
                $firstName,
                $lastName,
                $phone,
                (int) $yearOfStudy
            ]);

            $pdo->commit();

            set_flash(
                'success',
                'Registration successful. You can now log in.'
            );

            redirect('/login.php');

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Registration error: ' . $e->getMessage());

            $errors[] = 'Registration could not be completed. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<section class="section">
    <div class="container">

        <div class="card form-card registration-card">

            <div class="form-title">
                <span class="eyebrow">JOIN OUR PORTAL</span>

                <h1>Student Registration</h1>

                <p>
                    Complete the form below to create
                    your student account.
                </p>
            </div>

            <?php if ($errors): ?>

                <div class="alert alert-error">
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            <?php endif; ?>

            <form method="POST">

                <?= csrf_field() ?>

                <h3 class="form-section-title">
                    Personal Information
                </h3>

                <div class="form-group">
                    <label for="full_name">Full Name</label>

                    <input class="form-control"
                           id="full_name"
                           name="full_name"
                           maxlength="150"
                           required
                           value="<?= e($fullName) ?>">
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="first_name">First Name</label>

                        <input class="form-control"
                               id="first_name"
                               name="first_name"
                               maxlength="80"
                               required
                               value="<?= e($firstName) ?>">
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name</label>

                        <input class="form-control"
                               id="last_name"
                               name="last_name"
                               maxlength="80"
                               required
                               value="<?= e($lastName) ?>">
                    </div>

                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input class="form-control"
                           type="email"
                           id="email"
                           name="email"
                           maxlength="150"
                           required
                           value="<?= e($email) ?>">
                </div>

                <div class="form-group">
                    <label for="admission_number">
                        Admission Number
                    </label>

                    <input class="form-control"
                           id="admission_number"
                           name="admission_number"
                           maxlength="50"
                           required
                           value="<?= e($admissionNumber) ?>">
                </div>

                <h3 class="form-section-title">
                    Academic Information
                </h3>

                <div class="form-group">
                    <label for="programme_id">
                        Academic Programme
                    </label>

                    <select class="form-control"
                            id="programme_id"
                            name="programme_id"
                            required>

                        <option value="">Select a programme</option>

                        <?php foreach ($programmes as $programme): ?>

                            <option
                                value="<?= e($programme['id']) ?>"
                                <?= $programmeId == $programme['id']
                                    ? 'selected' : '' ?>>

                                <?= e($programme['programme_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="year_of_study">
                            Year of Study
                        </label>

                        <select class="form-control"
                                id="year_of_study"
                                name="year_of_study"
                                required>

                            <?php for ($i = 1; $i <= 8; $i++): ?>

                                <option value="<?= $i ?>"
                                    <?= $yearOfStudy == $i
                                        ? 'selected' : '' ?>>

                                    Year <?= $i ?>

                                </option>

                            <?php endfor; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>

                        <input class="form-control"
                               id="phone"
                               name="phone"
                               maxlength="30"
                               value="<?= e($phone) ?>">
                    </div>

                </div>

                <h3 class="form-section-title">
                    Account Security
                </h3>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input class="form-control"
                           type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           autocomplete="new-password"
                           required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <input class="form-control"
                           type="password"
                           id="confirm_password"
                           name="confirm_password"
                           minlength="8"
                           autocomplete="new-password"
                           required>
                </div>

                <button class="btn btn-primary btn-full"
                        type="submit">
                    Create Student Account
                </button>

                <p class="form-bottom-text">
                    Already registered?
                    <a href="<?= BASE_URL ?>/login.php">
                        Log in here
                    </a>
                </p>

            </form>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
