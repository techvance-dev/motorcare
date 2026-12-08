<?php

namespace App\Models;

use App\Core\Database;

class MaintenanceSetting
{
    /** Pengaturan per kendaraan, termasuk jenis perawatan yang belum punya baris pengaturan. */
    public static function forVehicle(int $vehicleId, int $userId): array
    {
        return Database::all(
            'SELECT t.id AS type_id, t.name AS type_name, t.description,
                    s.id AS setting_id, s.interval_km, s.interval_months, COALESCE(s.is_active, 0) AS is_active
             FROM maintenance_types t
             LEFT JOIN vehicle_maintenance_settings s ON s.maintenance_type_id = t.id AND s.vehicle_id = ?
             WHERE (t.user_id IS NULL OR t.user_id = ?) AND (t.is_active = 1 OR s.id IS NOT NULL)
             ORDER BY t.user_id IS NOT NULL, t.name',
            [$vehicleId, $userId]
        );
    }

    public static function save(int $vehicleId, int $typeId, ?int $km, ?int $months, bool $active): void
    {
        Database::run(
            'INSERT INTO vehicle_maintenance_settings (vehicle_id, maintenance_type_id, interval_km, interval_months, is_active)
             VALUES (?,?,?,?,?)
             ON DUPLICATE KEY UPDATE interval_km = VALUES(interval_km), interval_months = VALUES(interval_months), is_active = VALUES(is_active)',
            [$vehicleId, $typeId, $km, $months, $active ? 1 : 0]
        );
    }
}
