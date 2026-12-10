<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'Add Vehicle | Vehicle Maintenance Tracker';

$vehicle = [
    'make' => '',
    'model' => '',
    'year' => '',
    'mileage' => '0'
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $vehicle = getVehicleFormData();
    $errors = validateVehicle($vehicle);

    if (empty($errors)) {
        try {
            $connection = getDatabaseConnection();

            // Associate the vehicle with the authenticated user.
            $statement = $connection->prepare(
                'INSERT INTO vehicles (user_id, make, model, year, mileage)
                 VALUES (:user_id, :make, :model, :year, :mileage)'
            );

            $statement->execute([
                'user_id' => getCurrentUserId(),
                'make' => $vehicle['make'],
                'model' => $vehicle['model'],
                'year' => (int) $vehicle['year'],
                'mileage' => (int) $vehicle['mileage']
            ]);

            header('Location: /vehicles/', true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Unable to add vehicle. Please try again later.';
        }
    }
}

$formAction = '/vehicles/create.php';
$submitLabel = 'Add Vehicle';

require __DIR__ . '/../includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Add Vehicle</h1>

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