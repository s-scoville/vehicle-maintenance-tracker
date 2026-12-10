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
                            <td><?= escape((string) $vehicle['year']) ?></td>
                            <td><?= escape($vehicle['make']) ?></td>
                            <td><?= escape($vehicle['model']) ?></td>
                            <td>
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

<?php require __DIR__ . '/../includes/footer.php'; ?>