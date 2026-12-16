
<?php

require_once __DIR__ . '/includes/functions.php';

$page_title = 'Academic Programmes';

$stmt = $pdo->query("
    SELECT *
    FROM programmes
    ORDER BY programme_name ASC
");

$programmes = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';

?>

<section class="page-header">
    <div class="container">

        <span class="eyebrow">ACADEMIC INFORMATION</span>

        <h1>Academic Programmes</h1>

        <p>
            Explore the academic programmes offered
            by our university department.
        </p>

    </div>
</section>

<section class="section">
    <div class="container">

        <?php if ($programmes): ?>

            <div class="programme-grid">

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
                            <strong>Duration:</strong>
                            <?= e($programme['duration_years']) ?>
                            years
                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="card empty-state">
                <h3>No programmes available</h3>

                <p>
                    Academic programmes will appear here
                    once they have been added.
                </p>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
