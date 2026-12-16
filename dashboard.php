<?php
require_once __DIR__ . '/includes/auth.php';

require_login();

$userId = (int) $_SESSION['user_id'];
$userRole = $_SESSION['user_role'] ?? 'student';

$pageTitle = 'Dashboard';

if ($userRole === 'admin') {
    $studentCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM students"
    )->fetchColumn();

    $programmeCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM programmes"
    )->fetchColumn();

    $enquiryCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM enquiries"
    )->fetchColumn();

    $recentStudents = $pdo->query(
        "SELECT
            s.id,
            s.admission_number,
            s.first_name,
            s.last_name,
            u.email,
            p.programme_name
         FROM students s
         INNER JOIN users u ON u.id = s.user_id
         LEFT JOIN programmes p ON p.id = s.programme_id
         ORDER BY s.id DESC
         LIMIT 5"
    )->fetchAll();

} else {
    $stmt = $pdo->prepare(
        "SELECT
            u.full_name,
            u.email,
            s.admission_number,
            s.first_name,
            s.last_name,
            s.phone,
            s.year_of_study,
            p.programme_name,
            p.programme_code,
            p.duration_years
         FROM users u
         LEFT JOIN students s ON s.user_id = u.id
         LEFT JOIN programmes p ON p.id = s.programme_id
         WHERE u.id = ?
         LIMIT 1"
    );

    $stmt->execute([$userId]);
    $student = $stmt->fetch();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Dashboard</h1>
        <p>Welcome to your university information portal.</p>
    </div>
</div>

<section class="section-sm">
    <div class="container">

        <?php if ($userRole === 'admin'): ?>

            <div class="dashboard-welcome">
                <div>
                    <h1>Welcome, Administrator</h1>
                    <p>Here is an overview of the university portal.</p>
                </div>

                <a href="<?= BASE_URL ?>/students.php" class="btn btn-primary">
                    Manage Students
                </a>
            </div>

            <div class="dashboard-grid">

                <div class="stat-card">
                    <span class="stat-label">Registered Students</span>
                    <strong class="stat-value">
                        <?= number_format($studentCount) ?>
                    </strong>
                    <span class="stat-note">Students in the system</span>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Academic Programmes</span>
                    <strong class="stat-value">
                        <?= number_format($programmeCount) ?>
                    </strong>
                    <span class="stat-note">Available programmes</span>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Enquiries</span>
                    <strong class="stat-value">
                        <?= number_format($enquiryCount) ?>
                    </strong>
                    <span class="stat-note">Messages received</span>
                </div>

            </div>

            <div class="dashboard-panel">
                <h2>Recently Registered Students</h2>

                <?php if ($recentStudents): ?>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Admission No.</th>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Programme</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($recentStudents as $row): ?>
                                    <tr>
                                        <td><?= e($row['admission_number']) ?></td>
                                        <td>
                                            <?= e($row['first_name'] . ' ' . $row['last_name']) ?>
                                        </td>
                                        <td><?= e($row['email']) ?></td>
                                        <td><?= e($row['programme_name'] ?? 'Not assigned') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php else: ?>

                    <div class="empty-state">
                        <h3>No students yet</h3>
                        <p>Registered students will appear here.</p>
                    </div>

                <?php endif; ?>
            </div>

        <?php else: ?>

            <div class="dashboard-welcome">
                <div>
                    <h1>Hello, <?= e($_SESSION['user_name'] ?? 'Student') ?>!</h1>
                    <p>Welcome back. Here is your academic information.</p>
                </div>

                <a href="<?= BASE_URL ?>/profile.php" class="btn btn-outline">
                    Update Profile
                </a>
            </div>

            <?php if ($student): ?>

                <div class="dashboard-grid">

                    <div class="stat-card">
                        <span class="stat-label">Admission Number</span>
                        <strong class="stat-value" style="font-size: 21px;">
                            <?= e($student['admission_number'] ?? 'Not assigned') ?>
                        </strong>
                        <span class="stat-note">Your student identification</span>
                    </div>

                    <div class="stat-card">
                        <span class="stat-label">Year of Study</span>
                        <strong class="stat-value">
                            <?= e($student['year_of_study'] ?? '—') ?>
                        </strong>
                        <span class="stat-note">Current academic year</span>
                    </div>

                    <div class="stat-card">
                        <span class="stat-label">Programme Duration</span>
                        <strong class="stat-value">
                            <?= e($student['duration_years'] ?? '—') ?>
                        </strong>
                        <span class="stat-note">Years of study</span>
                    </div>

                </div>

                <div class="dashboard-content">

                    <div class="dashboard-panel">
                        <h2>Student Information</h2>

                        <div class="info-list">

                            <div class="info-row">
                                <span>Full Name</span>
                                <strong><?= e($student['full_name']) ?></strong>
                            </div>

                            <div class="info-row">
                                <span>Email Address</span>
                                <strong><?= e($student['email']) ?></strong>
                            </div>

                            <div class="info-row">
                                <span>Admission Number</span>
                                <strong><?= e($student['admission_number'] ?? 'Not assigned') ?></strong>
                            </div>

                            <div class="info-row">
                                <span>Phone Number</span>
                                <strong><?= e($student['phone'] ?? 'Not provided') ?></strong>
                            </div>

                            <div class="info-row">
                                <span>Programme</span>
                                <strong><?= e($student['programme_name'] ?? 'Not assigned') ?></strong>
                            </div>

                            <div class="info-row">
                                <span>Year of Study</span>
                                <strong><?= e($student['year_of_study'] ?? 'Not provided') ?></strong>
                            </div>

                        </div>
                    </div>

                    <div class="dashboard-panel">
                        <h2>Quick Actions</h2>

                        <p class="mb-3">
                            Use these shortcuts to manage your portal account.
                        </p>

                        <div class="form-actions">
                            <a href="<?= BASE_URL ?>/profile.php" class="btn btn-primary w-full">
                                Edit My Profile
                            </a>

                            <a href="<?= BASE_URL ?>/programmes.php" class="btn btn-secondary w-full">
                                View Programmes
                            </a>

                            <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline w-full">
                                Contact Administration
                            </a>
                        </div>
                    </div>

                </div>

            <?php else: ?>

                <div class="alert alert-warning">
                    Your student record has not yet been linked to your account.
                    Please contact the administrator.
                </div>

            <?php endif; ?>

        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>