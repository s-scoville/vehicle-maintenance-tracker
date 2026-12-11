<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'Add Maintenance Record | Vehicle Maintenance Tracker';

$record = [
    'vehicle_id' => '',
    'category' => '',
    'service_date' => date('Y-m-d'),
    'mileage' => '',
    'cost' => '0.00',
    'notes' => ''
];

$vehicles = [];
$errors = [];

try {
    $vehicles = getOwnedVehicles();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Unable to retrieve vehicles.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $record = getMaintenanceFormData();
    $errors = validateMaintenance($record);

    if (empty($errors)) {
        try {
            $connection = getDatabaseConnection();

            // Insert only if the selected vehicle belongs
            // to the authenticated user.
            $statement = $connection->prepare(
                'INSERT INTO maintenance_records
                    (vehicle_id, category, service_date, mileage, cost, notes)
                 SELECT
                    v.vehicle_id,
                    :category,
                    :service_date,
                    :mileage,
                    :cost,
                    :notes
                 FROM vehicles AS v
                 WHERE v.vehicle_id = :vehicle_id
                   AND v.user_id = :user_id'
            );

            $statement->execute([
                'vehicle_id' => (int) $record['vehicle_id'],
                'user_id' => getCurrentUserId(),
                'category' => $record['category'],
                'service_date' => $record['service_date'],
                'mileage' => (int) $record['mileage'],
                'cost' => $record['cost'],
                'notes' => $record['notes'] === ''
                    ? null : $record['notes']
            ]);

            if ($statement->rowCount() === 0) {
                $errors[] = 'Please select a vehicle belonging to your account.';
            } else {
                header('Location: /maintenance/', true, 303);
                exit;
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Unable to add maintenance record. Please try again later.';
        }
    }
}

$formAction = '/maintenance/create.php';
$submitLabel = 'Add Maintenance Record';

require __DIR__ . '/../includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Add Maintenance Record</h1>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php endif; ?>

                <?php if (empty($vehicles)): ?>

                    <div class="alert alert-info" role="alert">
                        You must add a vehicle before creating
                        maintenance records.
                    </div>

                    <div class="d-flex gap-2">

                        <a href="/vehicles/create.php"
                           class="btn btn-primary">
                            Add Vehicle
                        </a>

                        <a href="/maintenance/"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                    </div>

                <?php else: ?>

                    <?php require __DIR__ . '/../includes/maintenance-form.php'; ?>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>