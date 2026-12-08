<?php

namespace App\Models;

use App\Core\Database;

class Odometer
{
    public static function log(int $vehicleId, ?int $prev, int $new, string $source, ?string $reason): void
    {
        Database::run(
            'INSERT INTO odometer_logs (vehicle_id, previous_km, new_km, source, reason) VALUES (?,?,?,?,?)',
            [$vehicleId, $prev, $new, $source, $reason]
        );
    }

    public static function history(int $vehicleId, int $limit = 50): array
    {
        return Database::all(
            'SELECT * FROM odometer_logs WHERE vehicle_id = ? ORDER BY recorded_at DESC, id DESC LIMIT ' . (int) $limit,
            [$vehicleId]
        );
    }

    /** Titik data untuk estimasi: bukan koreksi, urut waktu. */
    public static function points(int $vehicleId): array
    {
        return Database::all(
            "SELECT new_km, recorded_at FROM odometer_logs WHERE vehicle_id = ? AND source <> 'correction' ORDER BY recorded_at, id",
            [$vehicleId]
        );
    }
}
