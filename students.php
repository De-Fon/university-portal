<?php
require_once __DIR__ . '/includes/auth.php';

require_admin();

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        s.id,
        s.user_id,
        s.admission_number,
        s.first_name,
        s.last_name,
        s.phone,
        s.year_of_study,
        u.email,
        p.programme_name
    FROM students s
    INNER JOIN users u ON u.id = s.user_id
    LEFT JOIN programmes p ON p.id = s.programme_id
";

$params = [];

if ($search !== '') {
    $sql .= "
        WHERE
            s.admission_number LIKE ?
            OR s.first_name LIKE ?
            OR s.last_name LIKE ?
            OR u.email LIKE ?
    ";

    $term = '%' . $search . '%';

    $params = [
        $term,
        $term,
        $term,
        $term
    ];
}

$sql .= " ORDER BY s.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll();

$pageTitle = 'Manage Students';

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Student Management</h1>
        <p>View, search, edit, and manage registered student records.</p>
    </div>
</div>

<section class="section-sm">
    <div class="container">

        <div class="dashboard-welcome">
            <div>
                <h1>Student Directory</h1>
                <p>
                    <?= count($students) ?> student record(s) found.
                </p>
            </div>
        </div>

        <div class="table-card">

            <div class="table-toolbar">
                <h2>Registered Students</h2>

                <form method="GET" class="search-form">
                    <input
                        type="search"
                        name="search"
                        value="<?= e($search) ?>"
                        placeholder="Search students..."
                        aria-label="Search students"
                    >

                    <button type="submit" class="btn btn-primary btn-small">
                        Search
                    </button>

                    <?php if ($search !== ''): ?>
                        <a href="<?= BASE_URL ?>/students.php" class="btn btn-outline btn-small">
                            Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if ($students): ?>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Admission No.</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Programme</th>
                                <th>Year</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($student['admission_number']) ?></strong>
                                    </td>

                                    <td>
                                        <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
                                    </td>

                                    <td><?= e($student['email']) ?></td>

                                    <td>
                                        <?= e($student['programme_name'] ?? 'Not assigned') ?>
                                    </td>

                                    <td>
                                        <?= e($student['year_of_study'] ?? '—') ?>
                                    </td>

                                    <td>
                                        <div class="table-actions">

                                            <a
                                                href="<?= BASE_URL ?>/student_edit.php?id=<?= (int) $student['id'] ?>"
                                                class="btn btn-secondary btn-small"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="<?= BASE_URL ?>/student_delete.php"
                                                class="inline-form"
                                                onsubmit="return confirm('Are you sure you want to delete this student account? This action cannot be undone.');"
                                            >
                                                <?= csrf_field() ?>

                                                <input
                                                    type="hidden"
                                                    name="student_id"
                                                    value="<?= (int) $student['id'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn btn-danger btn-small"
                                                >
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="empty-state">
                    <h3>No students found</h3>

                    <p>
                        <?php if ($search !== ''): ?>
                            Try another search term.
                        <?php else: ?>
                            Registered student accounts will appear here.
                        <?php endif; ?>
                    </p>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>