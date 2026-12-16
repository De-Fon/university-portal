
<?php

require_once __DIR__ . '/includes/functions.php';

$page_title = 'Home';

$stmt = $pdo->query("
    SELECT id, programme_name, programme_code, description,
           duration_years
    FROM programmes
    ORDER BY programme_name
    LIMIT 3
");

$programmes = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';

?>

<section class="hero">
    <div class="container hero-grid">

        <div class="hero-content">

            <span class="eyebrow">
                STUDENT INFORMATION MANAGEMENT SYSTEM
            </span>

            <h1>
                Your Academic Journey,
                <span>Organised in One Place.</span>
            </h1>

            <p>
                Welcome to the University Student Portal.
                Access academic programmes, manage your student
                information and stay connected with your department
                through one convenient platform.
            </p>

            <div class="hero-actions">

                <a href="<?= BASE_URL ?>/register.php"
                   class="btn btn-primary">
                    Get Started
                </a>

                <a href="<?= BASE_URL ?>/programmes.php"
                   class="btn btn-outline">
                    Explore Programmes
                </a>

            </div>

            <div class="hero-note">
                A simple and convenient way to manage your
                academic information.
            </div>

        </div>

        <div class="hero-visual">

            <div class="hero-panel">

                <div class="hero-panel-top">
                    <span class="status-dot"></span>
                    Student Portal
                    <span class="panel-label">ONLINE</span>
                </div>

                <div class="hero-panel-body">

                    <div class="hero-icon">U</div>

                    <h3>Welcome to Your Portal</h3>

                    <p>
                        Your academic information,
                        accessible whenever you need it.
                    </p>

                    <div class="preview-row">
                        <span>Academic Programmes</span>
                        <strong>Explore</strong>
                    </div>

                    <div class="preview-row">
                        <span>Student Account</span>
                        <strong>Manage</strong>
                    </div>

                    <div class="preview-row">
                        <span>Department Enquiries</span>
                        <strong>Connect</strong>
                    </div>

                </div>

            </div>

            <div class="floating-card">
                <strong>One Portal.</strong>
                <span>Your Academic Information.</span>
            </div>

        </div>

    </div>
</section>

<section class="section">
    <div class="container">

        <div class="section-heading center">
            <span class="eyebrow">OUR PLATFORM</span>

            <h2>Everything You Need in One Place</h2>

            <p>
                Access the essential services you need
                throughout your academic journey.
            </p>
        </div>

        <div class="feature-grid">

            <article class="card feature-card">
                <div class="feature-icon">01</div>

                <h3>Student Registration</h3>

                <p>
                    Create your student account and
                    maintain your personal academic information.
                </p>
            </article>

            <article class="card feature-card">
                <div class="feature-icon">02</div>

                <h3>Academic Programmes</h3>

                <p>
                    Explore available university programmes,
                    descriptions and study durations.
                </p>
            </article>

            <article class="card feature-card">
                <div class="feature-icon">03</div>

                <h3>Student Dashboard</h3>

                <p>
                    View your account information and
                    access your student profile.
                </p>
            </article>

        </div>

    </div>
</section>

<section class="section programme-section">
    <div class="container">

        <div class="section-heading section-heading-row">

            <div>
                <span class="eyebrow">ACADEMIC OPPORTUNITIES</span>

                <h2>Explore Our Programmes</h2>

                <p>
                    Discover some of the academic programmes
                    available in our department.
                </p>
            </div>

            <a href="<?= BASE_URL ?>/programmes.php"
               class="text-link">
                View All Programmes →
            </a>

        </div>

        <div class="programme-grid">

            <?php if ($programmes): ?>

                <?php foreach ($programmes as $programme): ?>

                    <article class="card programme-card">

                        <span class="programme-code">
                            <?= e($programme['programme_code']) ?>
                        </span>

                        <h3>
                            <?= e($programme['programme_name']) ?>
                        </h3>

                        <p>
                            <?= e($programme['description']) ?>
                        </p>

                        <div class="programme-meta">
                            <?= e($programme['duration_years']) ?>
                            Years
                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="card">
                    No academic programmes are available yet.
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>

<section class="cta-section">
    <div class="container cta-content">

        <div>
            <span class="eyebrow light-eyebrow">
                GET STARTED TODAY
            </span>

            <h2>Take Control of Your Academic Information.</h2>

            <p>
                Create your account and access your student portal.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/register.php"
           class="btn btn-light">
            Create Student Account
        </a>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
