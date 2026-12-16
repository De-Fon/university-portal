<?php
require_once __DIR__ . '/functions.php';

$user = current_user();
$flash = get_flash();

$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="University Student Information Management Portal">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container nav-container">

        <a href="<?= BASE_URL ?>/index.php" class="brand">
            <span class="brand-mark">U</span>
            <span class="brand-text">
                <strong>UniPortal</strong>
                <small>Student Information System</small>
            </span>
        </a>

        <button
            class="menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Toggle navigation"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="<?= BASE_URL ?>/index.php">Home</a>
            <a href="<?= BASE_URL ?>/programmes.php">Programmes</a>
            <a href="<?= BASE_URL ?>/contact.php">Contact</a>

            <?php if ($user): ?>

                <a href="<?= BASE_URL ?>/dashboard.php">Dashboard</a>
                <a href="<?= BASE_URL ?>/profile.php">My Profile</a>

                <?php if (is_admin()): ?>
                    <a href="<?= BASE_URL ?>/students.php">Students</a>
                    <a href="<?= BASE_URL ?>/admin/enquiries.php">Enquiries</a>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/logout.php" class="nav-logout-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-small">
                        Logout
                    </button>
                </form>

            <?php else: ?>

                <a href="<?= BASE_URL ?>/login.php">Login</a>
                <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary btn-small">
                    Register
                </a>

            <?php endif; ?>
        </nav>

    </div>
</header>

<main class="site-main">

    <?php if ($flash): ?>
        <div class="container flash-container">
            <div class="alert alert-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        </div>
    <?php endif; ?>