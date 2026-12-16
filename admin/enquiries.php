<?php declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

require_admin();

$page_title = 'Manage Enquiries';

$search = trim($_GET['search'] ?? '');
$status_filter = trim($_GET['status'] ?? '');

$allowed_statuses = ['New', 'In Progress', 'Resolved'];

$sql = "
    SELECT
        id,
        name,
        email,
        subject,
        message,
        status,
        created_at
    FROM enquiries
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            name LIKE :search_name
            OR email LIKE :search_email
            OR subject LIKE :search_subject
            OR message LIKE :search_message
        )
    ";

    $search_term = '%' . $search . '%';

    $params['search_name'] = $search_term;
    $params['search_email'] = $search_term;
    $params['search_subject'] = $search_term;
    $params['search_message'] = $search_term;
}

if (in_array($status_filter, $allowed_statuses, true)) {
    $sql .= " AND status = :status";
    $params['status'] = $status_filter;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$enquiries = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>Manage Enquiries</h1>
        <p>Review messages submitted through the university contact form.</p>
    </div>
</section>

<section class="section">
    <div class="card">

        <h2>Enquiry Records</h2>

        <form method="GET" action="enquiries.php" class="form-row">

            <div class="form-group">
                <label for="search">Search enquiries</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    placeholder="Name, email, subject or message"
                    value="<?= e($search) ?>"
                >
            </div>

            <div class="form-group">
                <label for="status">Filter by status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>

                    <?php foreach ($allowed_statuses as $status): ?>
                        <option
                            value="<?= e($status) ?>"
                            <?= $status_filter === $status ? 'selected' : '' ?>
                        >
                            <?= e($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">
                    Search
                </button>
            </div>

        </form>

        <p>
            <strong><?= count($enquiries) ?></strong>
            enquiry record(s) found.
        </p>

        <?php if (empty($enquiries)): ?>

            <div class="alert alert-info">
                No enquiries found.
            </div>

        <?php else: ?>

            <div class="table-responsive">
                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($enquiries as $enquiry): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($enquiry['name']) ?>
                                    </strong>
                                    <br>
                                    <small>
                                        <?= e($enquiry['email']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= e($enquiry['subject']) ?>
                                </td>

                                <td>
                                    <?= nl2br(e($enquiry['message'])) ?>
                                </td>

                                <td>
                                    <?= e(date(
                                        'd M Y, H:i',
                                        strtotime($enquiry['created_at'])
                                    )) ?>
                                </td>

                                <td>
                                    <span class="status-badge">
                                        <?= e($enquiry['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <form
                                        method="POST"
                                        action="enquiry_update.php"
                                    >
                                        <?= csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $enquiry['id'] ?>"
                                        >

                                        <select name="status" required>
                                            <?php foreach ($allowed_statuses as $status): ?>
                                                <option
                                                    value="<?= e($status) ?>"
                                                    <?= $enquiry['status'] === $status ? 'selected' : '' ?>
                                                >
                                                    <?= e($status) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <button
                                            type="submit"
                                            class="btn btn-primary btn-sm"
                                        >
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
