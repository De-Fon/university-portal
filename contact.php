
<?php

require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact Us';

$errors = [];

$name = '';
$email = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf_token();

    $name = post_value('name');
    $email = post_value('email');
    $subject = post_value('subject');
    $message = post_value('message');

    if ($name === '' || strlen($name) > 150) {
        $errors[] = 'Enter a valid name.';
    }

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($subject === '' || strlen($subject) > 200) {
        $errors[] = 'Enter a valid subject.';
    }

    if ($message === '' || strlen($message) > 5000) {
        $errors[] = 'Enter a message of up to 5000 characters.';
    }

    if (!$errors) {

        $userId = is_logged_in()
            ? (int) $_SESSION['user_id']
            : null;

        $stmt = $pdo->prepare("
            INSERT INTO enquiries
            (user_id, name, email, subject, message)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $userId,
            $name,
            $email,
            $subject,
            $message
        ]);

        set_flash(
            'success',
            'Your enquiry has been submitted successfully.'
        );

        redirect('/contact.php');
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<section class="page-header">
    <div class="container">

        <span class="eyebrow">WE ARE HERE TO HELP</span>

        <h1>Contact Our Department</h1>

        <p>
            Have a question or need assistance?
            Send us a message using the form below.
        </p>

    </div>
</section>

<section class="section">
    <div class="container contact-layout">

        <div class="contact-information">

            <div class="section-heading">
                <h2>Get in Touch</h2>

                <p>
                    We welcome questions about academic
                    programmes, student registration
                    and general departmental matters.
                </p>
            </div>

            <div class="card contact-info-card">

                <h3>Department Support</h3>

                <p>
                    Use the enquiry form to communicate
                    with the department.
                </p>

                <div class="contact-info-item">
                    <strong>Service</strong>
                    <span>Student Information Support</span>
                </div>

                <div class="contact-info-item">
                    <strong>Platform</strong>
                    <span>University Student Portal</span>
                </div>

            </div>

        </div>

        <div class="card contact-form-card">

            <h2>Send an Enquiry</h2>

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

                <div class="form-group">
                    <label for="name">Full Name</label>

                    <input class="form-control"
                           type="text"
                           id="name"
                           name="name"
                           maxlength="150"
                           required
                           value="<?= e($name) ?>">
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
                    <label for="subject">Subject</label>

                    <input class="form-control"
                           type="text"
                           id="subject"
                           name="subject"
                           maxlength="200"
                           required
                           value="<?= e($subject) ?>">
                </div>

                <div class="form-group">
                    <label for="message">Message</label>

                    <textarea class="form-control"
                              id="message"
                              name="message"
                              maxlength="5000"
                              required><?= e($message) ?></textarea>
                </div>

                <button type="submit"
                        class="btn btn-primary btn-full">
                    Submit Enquiry
                </button>

            </form>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
