<?php

namespace App\Models;

use App\Core\Database;

class MaintenanceType
{
    public static function listForUser(int $userId, bool $onlyActive = false): array
    {
        $sql = 'SELECT * FROM maintenance_types WHERE (user_id IS NULL OR user_id = ?)';
        if ($onlyActive) {
            $sql .= ' AND is_active = 1';
        }

        return Database::all($sql . ' ORDER BY user_id IS NOT NULL, name', [$userId]);
    }

    public static function findAccessible(int $id, int $userId): ?array
    {
        return Database::one('SELECT * FROM maintenance_types WHERE id = ? AND (user_id IS NULL OR user_id = ?)', [$id, $userId]);
    }

    public static function findOwned(int $id, int $userId): ?array
    {
        return Database::one('SELECT * FROM maintenance_types WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public static function create(int $userId, array $d): int
    {
        $id = Database::insert(
            'INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months) VALUES (?,?,?,?,?)',
            [$userId, $d['name'], $d['description'], $d['interval_km'], $d['interval_months']]
        );
        // Tambahkan ke semua kendaraan milik pengguna sebagai pengaturan awal
        Database::run(
            'INSERT INTO vehicle_maintenance_settings (vehicle_id, maintenance_type_id, interval_km, interval_months, is_active)
             SELECT v.id, ?, ?, ?, 1 FROM vehicles v WHERE v.user_id = ?',
            [$id, $d['interval_km'], $d['interval_months'], $userId]
        );

        return $id;
    }

    public static function update(int $id, int $userId, array $d): void
    {
        Database::run(
            'UPDATE maintenance_types SET name=?, description=?, default_interval_km=?, default_interval_months=? WHERE id=? AND user_id=?',
            [$d['name'], $d['description'], $d['interval_km'], $d['interval_months'], $id, $userId]
        );
    }

    public static function setActive(int $id, int $userId, bool $active): void
    {
        Database::run('UPDATE maintenance_types SET is_active=? WHERE id=? AND user_id=?', [$active ? 1 : 0, $id, $userId]);
    }
}
