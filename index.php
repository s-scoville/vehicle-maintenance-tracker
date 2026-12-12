<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Vehicle Maintenance Tracker';

$summary = null;
$vehicles = [];
$errors = [];

if (isLoggedIn()) {
    $pageTitle = 'Dashboard | Vehicle Maintenance Tracker';

    try {
        $summary = getDashboardSummary();
        $vehicles = getOwnedVehicles();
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

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

            <h2 class="h4 mb-0">My Vehicles</h2>

            <a href="/vehicles/create.php" class="btn btn-primary">
                Add Vehicle
            </a>

        </div>

        <?php if (empty($vehicles)): ?>

            <div class="card shadow-sm">
                <div class="card-body text-center py-5">

                    <h3 class="h5">No Vehicles Found</h3>

                    <p class="text-body-secondary mb-3">
                        Add your first vehicle to begin tracking
                        its maintenance history.
                    </p>

                    <a href="/vehicles/create.php" class="btn btn-primary">
                        Add Your First Vehicle
                    </a>

                </div>
            </div>

        <?php else: ?>

            <div class="card shadow-sm">
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead>
                            <tr>
                                <th scope="col">Year</th>
                                <th scope="col">Make</th>
                                <th scope="col">Model</th>
                                <th scope="col">Mileage</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($vehicles as $vehicle): ?>

                                <tr>

                                    <td>
                                        <?= escape((string) $vehicle['year']) ?>
                                    </td>

                                    <td>
                                        <?= escape($vehicle['make']) ?>
                                    </td>

                                    <td>
                                        <?= escape($vehicle['model']) ?>
                                    </td>

                                    <td class="text-nowrap">
                                        <?= number_format((int) $vehicle['mileage']) ?> mi
                                    </td>

                                    <td class="text-end text-nowrap">

                                        <a href="/vehicles/edit.php?id=<?= (int) $vehicle['vehicle_id'] ?>"
                                        class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <a href="/vehicles/delete.php?id=<?= (int) $vehicle['vehicle_id'] ?>"
                                        class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>
            </div>

        <?php endif; ?>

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