<?php

declare(strict_types=1);

/**
 * Returns the supported maintenance categories.
 */
function getMaintenanceCategories(): array
{
    return [
        'Oil Change',
        'Tires',
        'Brakes',
        'Battery',
        'Engine',
        'Transmission',
        'Cooling System',
        'Suspension',
        'Steering',
        'Electrical',
        'Exhaust',
        'Filters',
        'Fluids',
        'Inspection',
        'Other'
    ];
}

/**
 * Retrieves vehicles belonging to the authenticated user.
 */
function getOwnedVehicles(): array
{
    $connection = getDatabaseConnection();

    $statement = $connection->prepare(
        'SELECT vehicle_id, make, model, year, mileage
         FROM vehicles
         WHERE user_id = :user_id
         ORDER BY make, model, year'
    );

    $statement->execute([
        'user_id' => getCurrentUserId()
    ]);

    return $statement->fetchAll();
}

/**
 * Retrieves maintenance information from a submitted form.
 */
function getMaintenanceFormData(): array
{
    return [
        'vehicle_id' => trim(getPostString('vehicle_id')),
        'category' => trim(getPostString('category')),
        'service_date' => trim(getPostString('service_date')),
        'mileage' => trim(getPostString('mileage')),
        'cost' => trim(getPostString('cost')),
        'notes' => trim(getPostString('notes'))
    ];
}

/**
 * Validates submitted maintenance information.
 */
function validateMaintenance(array $record): array
{
    $errors = [];

    $vehicleId = filter_var(
        $record['vehicle_id'],
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1
            ]
        ]
    );

    if ($vehicleId === false) {
        $errors[] = 'Please select a valid vehicle.';
    }

    if (!in_array(
        $record['category'],
        getMaintenanceCategories(),
        true
    )) {
        $errors[] = 'Please select a valid maintenance category.';
    }

    $serviceDate = str_contains($record['service_date'], "\0")
        ? false
        : DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $record['service_date']
    );

    if (
        $serviceDate === false
        || $serviceDate->format('Y-m-d') !== $record['service_date']
        || $record['service_date'] < '1886-01-01'
        || $record['service_date'] > date('Y-m-d')
    ) {
        $errors[] = 'Please enter a valid service date that is not in the future.';
    }

    $mileage = filter_var(
        $record['mileage'],
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 0,
                'max_range' => 9999999
            ]
        ]
    );

    if ($mileage === false) {
        $errors[] = 'Mileage must be a whole number between 0 and 9,999,999.';
    }

    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $record['cost'])) {
        $errors[] = 'Cost must be between $0.00 and $99,999,999.99 with no more than two decimal places.';
    }

    if (strlen($record['notes']) > 2000) {
        $errors[] = 'Notes cannot exceed 2000 characters.';
    }
    
    return $errors;
}

/**
 * Retrieves a maintenance record belonging to the authenticated user.
 */
function getOwnedMaintenanceRecord(int $maintenanceId): ?array
{
    $connection = getDatabaseConnection();

    $statement = $connection->prepare(
        'SELECT
            mr.maintenance_id,
            mr.vehicle_id,
            mr.category,
            mr.service_date,
            mr.mileage,
            mr.cost,
            mr.notes,
            v.make,
            v.model,
            v.year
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

    $record = $statement->fetch();

    return $record === false ? null : $record;
}