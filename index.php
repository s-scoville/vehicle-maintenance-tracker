<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Vehicle Maintenance Tracker';

$summary = null;
$errors = [];

if (isLoggedIn()) {
    $pageTitle = 'Dashboard | Vehicle Maintenance Tracker';

    try {
        $summary = getDashboardSummary();
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        $errors[] = 'Unable to retrieve dashboard information. Please try again later.';
    }
}

require __DIR__ . '/includes/header.php';

?>

<?php if (isLoggedIn()): ?>

    <div class="mb-4">

        <h1 class="h2">Dashboard</h1>

        <p class="text-body-secondary mb-0">
            Welcome, <?= escape($_SESSION['username']) ?>!
        </p>

    </div>

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php else: ?>

        <div class="row g-3 mb-4">

            <div class="col-12 col-md-6">

                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">

                        <h2 class="h5 text-body-secondary">
                            Total Vehicles
                        </h2>

                        <p class="display-5 fw-semibold mb-3">
                            <?= number_format((int) $summary['vehicle_count']) ?>
                        </p>

                        <a href="/vehicles/"
                           class="btn btn-outline-primary">
                            Manage Vehicles
                        </a>

                    </div>
                </div>

            </div>

            <div class="col-12 col-md-6">

                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">

                        <h2 class="h5 text-body-secondary">
                            Maintenance Records
                        </h2>

                        <p class="display-5 fw-semibold mb-3">
                            <?= number_format((int) $summary['maintenance_count']) ?>
                        </p>

                        <a href="/maintenance/"
                           class="btn btn-outline-primary">
                            View Maintenance History
                        </a>

                    </div>
                </div>

            </div>

        </div>

    <?php endif; ?>

<?php else: ?>

    <h1>Vehicle Maintenance Tracker</h1>

    <p>Please log in or create an account to get started.</p>

    <a href="/login.php" class="btn btn-primary">
        Login
    </a>

    <a href="/register.php" class="btn btn-outline-secondary">
        Register
    </a>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>