<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'Edit Vehicle | Vehicle Maintenance Tracker';

$errors = [];

// Validate the requested vehicle ID.
$vehicleId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 1
    ]
]);

if ($vehicleId === false || $vehicleId === null) {
    http_response_code(400);
    exit('Invalid vehicle ID.');
}

try {
    $vehicle = getOwnedVehicle($vehicleId);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Unable to retrieve vehicle.');
}

// Reject missing vehicles and vehicles owned by other users.
if ($vehicle === null) {
    http_response_code(404);
    exit('Vehicle not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $vehicle = getVehicleFormData();
    $errors = validateVehicle($vehicle);

    if (empty($errors)) {
        try {
            $connection = getDatabaseConnection();

            // Update only a vehicle belonging to the authenticated user.
            $statement = $connection->prepare(
                'UPDATE vehicles
                 SET make = :make,
                     model = :model,
                     year = :year,
                     mileage = :mileage
                 WHERE vehicle_id = :vehicle_id 
                   AND user_id = :user_id'
            );

            $statement->execute([
                'make' => $vehicle['make'],
                'model' => $vehicle['model'],
                'year' => (int) $vehicle['year'],
                'mileage' => (int) $vehicle['mileage'],
                'vehicle_id' => $vehicleId,
                'user_id' => getCurrentUserId()
            ]);

            header('Location: /vehicles/', true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Unable to update vehicle. Please try again later.';
        }
    }
}

$formAction = '/vehicles/edit.php?id=' . $vehicleId;
$submitLabel = 'Save Changes';

require __DIR__ . '/../includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Edit Vehicle</h1>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php endif; ?>

                <?php require __DIR__ . '/../includes/vehicle-form.php'; ?>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>