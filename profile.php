<?php
require_once __DIR__ . '/includes/auth.php';

require_login();

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT
        u.full_name,
        u.email,
        s.phone
     FROM users u
     LEFT JOIN students s ON s.user_id = u.id
     WHERE u.id = ?
     LIMIT 1"
);

$stmt->execute([$userId]);
$profile = $stmt->fetch();

if (!$profile) {
    set_flash('error', 'Your account could not be found.');
    redirect('/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();

    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($fullName === '' || strlen($fullName) < 3) {
        $errors[] = 'Enter a valid full name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = 'Enter a valid phone number.';
    }

    $emailCheck = $pdo->prepare(
        "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1"
    );

    $emailCheck->execute([$email, $userId]);

    if ($emailCheck->fetch()) {
        $errors[] = 'That email address is already being used by another account.';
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
                $userId
            ]);

            $updateStudent = $pdo->prepare(
                "UPDATE students
                 SET phone = ?
                 WHERE user_id = ?"
            );

            $updateStudent->execute([
                $phone !== '' ? $phone : null,
                $userId
            ]);

            $pdo->commit();

            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_email'] = $email;

            set_flash('success', 'Your profile has been updated successfully.');
            redirect('/profile.php');

        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($exception->getMessage());
            $errors[] = 'We could not update your profile. Please try again.';
        }
    }

    $profile['full_name'] = $fullName;
    $profile['email'] = $email;
    $profile['phone'] = $phone;
}

$pageTitle = 'My Profile';

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>My Profile</h1>
        <p>Manage your personal account information.</p>
    </div>
</div>

<section class="section-sm">
    <div class="container">

        <div class="profile-layout">

            <div class="profile-summary">
                <div class="profile-avatar">
                    <?= e(strtoupper(substr($profile['full_name'], 0, 1))) ?>
                </div>

                <h2><?= e($profile['full_name']) ?></h2>

                <p><?= e($profile['email']) ?></p>

                <div class="mt-3">
                    <span class="badge">
                        <?= is_admin() ? 'Administrator' : 'Student Account' ?>
                    </span>
                </div>
            </div>

            <div class="profile-form">

                <h2 class="mb-2">Personal Information</h2>

                <p class="form-intro">
                    Update the information associated with your account.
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
                        <label for="full_name">Full Name</label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="<?= e($profile['full_name']) ?>"
                            required
                            minlength="3"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($profile['email']) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?= e($profile['phone'] ?? '') ?>"
                            placeholder="e.g. 0712345678"
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>

                        <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-outline">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>