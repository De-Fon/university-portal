
<?php

require_once __DIR__ . '/includes/auth.php';

require_guest();

$page_title = 'Student Login';

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf_token();

    $email = post_value('email');
    $password = $_POST['password'] ?? '';

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !is_string($password)
    ) {
        $errors[] = 'Enter a valid email address and password.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare("
            SELECT id, full_name, email, password, role
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            unset($_SESSION['csrf_token']);

            set_flash(
                'success',
                'Welcome back, ' . $user['full_name'] . '!'
            );

            redirect('/dashboard.php');

        } else {

            $errors[] = 'Incorrect email address or password.';

        }
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<section class="section">
    <div class="container">

        <div class="card form-card login-card">

            <div class="form-title center">
                <div class="login-icon">U</div>

                <span class="eyebrow">STUDENT ACCESS</span>

                <h1>Welcome Back</h1>

                <p>
                    Log in to access your student portal.
                </p>
            </div>

            <?php if ($errors): ?>

                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input class="form-control"
                           type="email"
                           id="email"
                           name="email"
                           autocomplete="username"
                           required
                           value="<?= e($email) ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input class="form-control"
                           type="password"
                           id="password"
                           name="password"
                           autocomplete="current-password"
                           required>
                </div>

                <button class="btn btn-primary btn-full"
                        type="submit">
                    Log In
                </button>

                <p class="form-bottom-text">
                    Don't have an account?
                    <a href="<?= BASE_URL ?>/register.php">
                        Register here
                    </a>
                </p>

            </form>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
