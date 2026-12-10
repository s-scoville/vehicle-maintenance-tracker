<?php

declare(strict_types=1);

/**
 * Retrieves vehicle information from a submitted form.
 */
function getVehicleFormData(): array
{
    return [
        'make' => trim(getPostString('make')),
        'model' => trim(getPostString('model')),
        'year' => trim(getPostString('year')),
        'mileage' => trim(getPostString('mileage'))
    ];
}

/**
 * Validates submitted vehicle information.
 */
function validateVehicle(array $vehicle): array
{
    $errors = [];

    if ($vehicle['make'] === '' || strlen($vehicle['make']) > 50) {
        $errors[] = 'Make is required and cannot exceed 50 characters.';
    }

    if ($vehicle['model'] === '' || strlen($vehicle['model']) > 50) {
        $errors[] = 'Model is required and cannot exceed 50 characters.';
    }

    $year = filter_var($vehicle['year'], FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 1886,
            'max_range' => (int) date('Y') + 1
        ]
    ]);

    if ($year === false) {
        $errors[] = 'Please enter a valid vehicle year.';
    }

    $mileage = filter_var($vehicle['mileage'], FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 0,
            'max_range' => 9999999
        ]
    ]);

    if ($mileage === false) {
        $errors[] = 'Mileage must be a whole number between 0 and 9,999,999.';
    }

    return $errors;
}

/**
 * Retrieves a vehicle belonging to the authenticated user.
 */
function getOwnedVehicle(int $vehicleId): ?array
{
    $connection = getDatabaseConnection();

    $statement = $connection->prepare(
        'SELECT vehicle_id, make, model, year, mileage
         FROM vehicles
         WHERE vehicle_id = :vehicle_id
           AND user_id = :user_id'
    );

    $statement->execute([
        'vehicle_id' => $vehicleId,
        'user_id' => getCurrentUserId()
    ]);

    $vehicle = $statement->fetch();

    return $vehicle === false ? null : $vehicle;
}