<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'Edit Maintenance Record | Vehicle Maintenance Tracker';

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
    $vehicles = getOwnedVehicles();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Unable to retrieve maintenance record.');
}

// Reject missing records and records belonging to another user.
if ($record === null) {
    http_response_code(404);
    exit('Maintenance record not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $record = getMaintenanceFormData();
    $errors = validateMaintenance($record);

    if (empty($errors)) {
        try {
            $connection = getDatabaseConnection();

            // Verify ownership of the selected vehicle.
            $selectedVehicle = getOwnedVehicle(
                (int) $record['vehicle_id']
            );

            if ($selectedVehicle === null) {
                $errors[] = 'Please select a vehicle belonging to your account.';
            } else {
                // Verify ownership of both the existing record
                // and the newly selected vehicle during the update.
                $statement = $connection->prepare(
                    'UPDATE maintenance_records AS mr
                     INNER JOIN vehicles AS current_vehicle
                        ON mr.vehicle_id = current_vehicle.vehicle_id
                     INNER JOIN vehicles AS selected_vehicle
                        ON selected_vehicle.vehicle_id = :vehicle_id
                     SET mr.vehicle_id = selected_vehicle.vehicle_id,
                         mr.category = :category,
                         mr.service_date = :service_date,
                         mr.mileage = :mileage,
                         mr.cost = :cost,
                         mr.notes = :notes
                     WHERE mr.maintenance_id = :maintenance_id
                       AND current_vehicle.user_id = :current_user_id
                       AND selected_vehicle.user_id = :selected_user_id'
                );

                $statement->execute([
                    'vehicle_id' => (int) $record['vehicle_id'],
                    'category' => $record['category'],
                    'service_date' => $record['service_date'],
                    'mileage' => (int) $record['mileage'],
                    'cost' => $record['cost'],
                    'notes' => $record['notes'] === ''
                        ? null : $record['notes'],
                    'maintenance_id' => $maintenanceId,
                    'current_user_id' => getCurrentUserId(),
                    'selected_user_id' => getCurrentUserId()
                ]);

                header('Location: /maintenance/', true, 303);
                exit;
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Unable to update maintenance record. Please try again later.';
        }
    }
}

$formAction = '/maintenance/edit.php?id=' . $maintenanceId;
$submitLabel = 'Save Changes';

require __DIR__ . '/../includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Edit Maintenance Record</h1>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php endif; ?>

                <?php require __DIR__ . '/../includes/maintenance-form.php'; ?>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>