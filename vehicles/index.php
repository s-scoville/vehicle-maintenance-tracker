<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

requireLogin();

$pageTitle = 'My Vehicles | Vehicle Maintenance Tracker';

$vehicles = [];
$errors = [];

try {
    $connection = getDatabaseConnection();

    // Retrieve only vehicles belonging to the authenticated user.
    $statement = $connection->prepare(
        'SELECT vehicle_id, make, model, year, mileage
         FROM vehicles
         WHERE user_id = :user_id
         ORDER BY make, model, year'
    );

    $statement->execute([
        'user_id' => getCurrentUserId()
    ]);

    $vehicles = $statement->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $errors[] = 'Unable to retrieve vehicles. Please try again later.';
}

require __DIR__ . '/../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="h2 mb-0">My Vehicles</h1>

    <a href="/vehicles/create.php" class="btn btn-primary">
        Add Vehicle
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

<?php elseif (empty($vehicles)): ?>

    <div class="card shadow-sm">
        <div class="card-body text-center py-5">

            <h2 class="h4">No Vehicles Found</h2>

            <p class="text-body-secondary mb-3">
                Add your first vehicle to begin tracking its maintenance history.
            </p>

            <a href="/vehicles/create.php" class="btn btn-primary">
                Add Your First Vehicle
            </a>

        </div>
    </div>

<?php else: ?>

    <?php require __DIR__ . '/../includes/vehicle-list.php'; ?>

<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>