<?php

namespace App\Models;

use App\Core\Database;

class Vehicle
{
    public static function listByUser(int $userId, bool $archived = false): array
    {
        return Database::all(
            'SELECT * FROM vehicles WHERE user_id = ? AND is_archived = ? ORDER BY name',
            [$userId, $archived ? 1 : 0]
        );
    }

    public static function findOwned(int $id, int $userId): ?array
    {
        return Database::one('SELECT * FROM vehicles WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public static function create(int $userId, array $d): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $id = Database::insert(
                'INSERT INTO vehicles (user_id, name, brand, model, year, plate_number, current_km) VALUES (?,?,?,?,?,?,?)',
                [$userId, $d['name'], $d['brand'], $d['model'], $d['year'], $d['plate_number'], $d['current_km']]
            );
            Odometer::log($id, null, $d['current_km'], 'initial', null);

            // Salin interval acuan dari jenis perawatan aktif (dapat diubah per kendaraan, BR-07)
            Database::run(
                'INSERT INTO vehicle_maintenance_settings (vehicle_id, maintenance_type_id, interval_km, interval_months, is_active)
                 SELECT ?, id, default_interval_km, default_interval_months, 1
                 FROM maintenance_types WHERE is_active = 1 AND (user_id IS NULL OR user_id = ?)',
                [$id, $userId]
            );
            $pdo->commit();

            return $id;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function update(int $id, int $userId, array $d): void
    {
        Database::run(
            'UPDATE vehicles SET name=?, brand=?, model=?, year=?, plate_number=? WHERE id=? AND user_id=?',
            [$d['name'], $d['brand'], $d['model'], $d['year'], $d['plate_number'], $id, $userId]
        );
    }

    public static function setArchived(int $id, int $userId, bool $archived): void
    {
        Database::run('UPDATE vehicles SET is_archived=? WHERE id=? AND user_id=?', [$archived ? 1 : 0, $id, $userId]);
    }

    public static function setKm(int $id, int $km): void
    {
        Database::run('UPDATE vehicles SET current_km=? WHERE id=?', [$km, $id]);
    }
}
