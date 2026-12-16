
<?php

require_once __DIR__ . '/functions.php';

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to access that page.');
        redirect('/login.php');
    }
}

function require_admin(): void
{
    require_login();

    if (!is_admin()) {
        http_response_code(403);

        exit(
            '<h1>Access denied</h1>'
            . '<p>You do not have administrator privileges.</p>'
            . '<p><a href="' . BASE_URL . '/dashboard.php">'
            . 'Return to dashboard</a></p>'
        );
    }
}

function require_guest(): void
{
    if (is_logged_in()) {
        redirect('/dashboard.php');
    }
}
