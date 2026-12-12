<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'Delete Vehicle | Vehicle Maintenance Tracker';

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

// Reject missing vehicles and vehicles owned by another user.
if ($vehicle === null) {
    http_response_code(404);
    exit('Vehicle not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    try {
        $connection = getDatabaseConnection();

        // Delete only a vehicle belonging to the authenticated owner.
        $statement = $connection->prepare(
            'DELETE FROM vehicles
             WHERE vehicle_id = :vehicle_id
               AND user_id = :user_id'
        );

        $statement->execute([
            ':vehicle_id' => $vehicleId,
            ':user_id' => getCurrentUserId()
        ]);

        header('Location: /vehicles/', true, 303);
        exit;
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        $errors[] = 'Unable to delete vehicle. Please try again later.';
    }
}

require __DIR__ . '/../includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="card shadow-sm border-danger">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Delete Vehicle</h1>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php endif; ?>

                <p>Are you sure you want to delete the following vehicle?</p>

                <div class="border rounded p-3 mb-4">

                    <h2 class="h5">
                        <?= escape((string) $vehicle['year']) ?>
                        <?= escape($vehicle['make']) ?>
                        <?= escape($vehicle['model']) ?>
                    </h2>

                    <p class="text-body-secondary mb-0">
                        Current Mileage:
                        <?= number_format((int) $vehicle['mileage']) ?> mi
                    </p>

                </div>

                <div class="alert alert-warning" role="alert">
                    <strong>Warning:</strong>
                    Deleting this vehicle will also permanently delete
                    all associated maintenance records.
                    This action cannot be undone.
                </div>

                <form method="POST"
                      action="/vehicles/delete.php?id=<?= $vehicleId ?>">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= escape(getCsrfToken()) ?>">

                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit" class="btn btn-danger">
                            Delete Vehicle
                        </button>

                        <a href="/vehicles/"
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