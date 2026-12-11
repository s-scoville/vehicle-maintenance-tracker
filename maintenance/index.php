<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'Maintenance History | Vehicle Maintenance Tracker';

$maintenanceRecords = [];
$errors = [];

try {
    $connection = getDatabaseConnection();

    // Retrieve maintenance records belonging to the authenticated user.
    $statement = $connection->prepare(
        'SELECT
            mr.maintenance_id,
            mr.category,
            mr.service_date,
            mr.mileage,
            mr.cost,
            mr.notes,
            v.vehicle_id,
            v.make,
            v.model,
            v.year
         FROM maintenance_records AS mr
         INNER JOIN vehicles AS v
            ON mr.vehicle_id = v.vehicle_id
         WHERE v.user_id = :user_id
         ORDER BY mr.service_date DESC, mr.maintenance_id DESC'
    );

    $statement->execute([
        'user_id' => getCurrentUserId()
    ]);

    $maintenanceRecords = $statement->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $errors[] = 'Unable to retrieve maintenance records. Please try again later.';
}

require __DIR__ . '/../includes/header.php';

?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

    <h1 class="h2 mb-0">Maintenance History</h1>

    <a href="/maintenance/create.php" class="btn btn-primary">
        Add Maintenance Record
    </a>

</div>

<?php if (!empty($errors)): ?>

    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

<?php elseif (empty($maintenanceRecords)): ?>

    <div class="card shadow-sm">
        <div class="card-body text-center py-5">

            <h2 class="h4">No Maintenance Records Found</h2>

            <p class="text-body-secondary mb-3">
                Add your first maintenance record to begin tracking
                your vehicle's service history.
            </p>

            <a href="/maintenance/create.php" class="btn btn-primary">
                Add Your First Maintenance Record
            </a>

        </div>
    </div>

<?php else: ?>

    <div class="card shadow-sm">
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th scope="col">Service Date</th>
                        <th scope="col">Vehicle</th>
                        <th scope="col">Category</th>
                        <th scope="col">Mileage</th>
                        <th scope="col">Cost</th>
                        <th scope="col">Notes</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($maintenanceRecords as $record): ?>

                        <tr>
                            <td class="text-nowrap">
                                <?= date('M j, Y', strtotime($record['service_date'])) ?>
                            </td>

                            <td>
                                <?= escape((string) $record['year']) ?>
                                <?= escape($record['make']) ?>
                                <?= escape($record['model']) ?>
                            </td>

                            <td>
                                <?= escape($record['category']) ?>
                            </td>

                            <td class="text-nowrap">
                                <?= number_format((int) $record['mileage']) ?> mi
                            </td>

                            <td class="text-nowrap">
                                $<?= number_format((float) $record['cost'], 2) ?>
                            </td>

                            <td class="text-break">
                                <?= escape($record['notes'] ?? '') ?>
                            </td>

                            <td class="text-end text-nowrap">

                                <a href="/maintenance/edit.php?id=<?= (int) $record['maintenance_id'] ?>"
                                class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <a href="/maintenance/delete.php?id=<?= (int) $record['maintenance_id'] ?>"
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

<?php require __DIR__ . '/../includes/footer.php'; ?>