<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'Delete Maintenance Record | Vehicle Maintenance Tracker';

$errors = [];

// Validate the requested maintenance record ID.
$maintenanceId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 1
    ]
]);

if ($maintenanceId === false || $maintenanceId === null) {
    http_response_code(400);
    exit('Invalid maintenance record ID.');
}

try {
    $record = getOwnedMaintenanceRecord($maintenanceId);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Unable to retrieve maintenance record.');
}

if ($record === null) {
    http_response_code(404);
    exit('Maintenance record not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    try {
        $connection = getDatabaseConnection();

        // Delete only maintenance records belonging
        // to vehicles owned by the authenticated user.
        $statement = $connection->prepare(
            'DELETE mr
             FROM maintenance_records AS mr
             INNER JOIN vehicles AS v
                ON mr.vehicle_id = v.vehicle_id
             WHERE mr.maintenance_id = :maintenance_id
               AND v.user_id = :user_id'
        );

        $statement->execute([
            'maintenance_id' => $maintenanceId,
            'user_id' => getCurrentUserId()
        ]);

        header('Location: /maintenance/', true, 303);
        exit;
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        $errors[] = 'Unable to delete maintenance record. Please try again later.';
    }
}

require __DIR__ . '/../includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="card border-danger shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Delete Maintenance Record</h1>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php endif; ?>

                <p>
                    Are you sure you want to delete the following
                    maintenance record?
                </p>

                <dl class="row">

                    <dt class="col-sm-4">Vehicle</dt>
                    <dd class="col-sm-8">
                        <?= escape((string) $record['year']) ?>
                        <?= escape($record['make']) ?>
                        <?= escape($record['model']) ?>
                    </dd>

                    <dt class="col-sm-4">Category</dt>
                    <dd class="col-sm-8">
                        <?= escape($record['category']) ?>
                    </dd>

                    <dt class="col-sm-4">Service Date</dt>
                    <dd class="col-sm-8">
                        <?= date('M j, Y', strtotime($record['service_date'])) ?>
                    </dd>

                    <dt class="col-sm-4">Service Mileage</dt>
                    <dd class="col-sm-8">
                        <?= number_format((int) $record['mileage']) ?> mi
                    </dd>

                    <dt class="col-sm-4">Cost</dt>
                    <dd class="col-sm-8">
                        $<?= number_format((float) $record['cost'], 2) ?>
                    </dd>

                    <dt class="col-sm-4">Notes</dt>
                    <dd class="col-sm-8 text-break">
                        <?= escape($record['notes'] ?? 'None') ?>
                    </dd>

                </dl>

                <div class="alert alert-danger" role="alert">
                    This maintenance record will be permanently deleted.
                    This action cannot be undone.
                </div>

                <form method="POST"
                      action="/maintenance/delete.php?id=<?= $maintenanceId ?>">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= escape(getCsrfToken()) ?>">

                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit" class="btn btn-danger">
                            Delete Maintenance Record
                        </button>

                        <a href="/maintenance/"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>