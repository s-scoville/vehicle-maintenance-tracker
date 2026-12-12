<?php

/**
 * Displays vehicle information using a responsive table
 * on larger screens and individual cards on smaller screens.
 *
 * Requires the $vehicles array to be defined by the calling page.
 */

?>

<!-- Desktop vehicle listing -->
<div class="card shadow-sm d-none d-md-block">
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

<!-- Mobile vehicle listing -->
<div class="d-md-none">

    <div class="row g-3">

        <?php foreach ($vehicles as $vehicle): ?>

            <div class="col-12">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <h3 class="h5 mb-3 text-break">
                            <?= escape((string) $vehicle['year']) ?>
                            <?= escape($vehicle['make']) ?>
                            <?= escape($vehicle['model']) ?>
                        </h3>

                        <div class="text-body-secondary small">
                            Current Mileage
                        </div>

                        <p class="fs-5 fw-semibold mb-3">
                            <?= number_format((int) $vehicle['mileage']) ?> mi
                        </p>

                        <div class="d-flex gap-2">

                            <a href="/vehicles/edit.php?id=<?= (int) $vehicle['vehicle_id'] ?>"
                               class="btn btn-outline-primary flex-fill">
                                Edit
                            </a>

                            <a href="/vehicles/delete.php?id=<?= (int) $vehicle['vehicle_id'] ?>"
                               class="btn btn-outline-danger flex-fill">
                                Delete
                            </a>

                        </div>

                    </div>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>