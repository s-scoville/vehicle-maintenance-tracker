<?php

declare(strict_types=1);

/**
 * Retrieves dashboard summary statistics for the authenticated user.
 */
function getDashboardSummary(): array
{
    $connection = getDatabaseConnection();

    $statement = $connection->prepare(
        'SELECT
            (
                SELECT COUNT(*)
                FROM vehicles
                WHERE user_id = :vehicle_user_id
            ) AS vehicle_count,
            (
                SELECT COUNT(*)
                FROM maintenance_records AS mr
                INNER JOIN vehicles AS v
                    ON mr.vehicle_id = v.vehicle_id
                WHERE v.user_id = :maintenance_user_id
            ) AS maintenance_count'
    );

    $statement->execute([
        'vehicle_user_id' => getCurrentUserId(),
        'maintenance_user_id' => getCurrentUserId()
    ]);

    return $statement->fetch();
}