<?php

namespace App\Models;

use App\Core\Database;

class ServiceRecord
{
    public static function create(array $d): int
    {
        return Database::insert(
            'INSERT INTO service_records (vehicle_id, maintenance_type_id, service_date, odometer_km, cost, workshop, notes)
             VALUES (?,?,?,?,?,?,?)',
            [$d['vehicle_id'], $d['type_id'], $d['service_date'], $d['odometer_km'], $d['cost'], $d['workshop'], $d['notes']]
        );
    }

    public static function find(int $id, int $vehicleId): ?array
    {
        return Database::one('SELECT * FROM service_records WHERE id = ? AND vehicle_id = ?', [$id, $vehicleId]);
    }

    public static function setArchived(int $id, int $vehicleId, bool $archived): void
    {
        Database::run('UPDATE service_records SET is_archived=? WHERE id=? AND vehicle_id=?', [$archived ? 1 : 0, $id, $vehicleId]);
    }

    public static function listForVehicle(int $vehicleId, ?string $from = null, ?string $to = null, bool $includeArchived = false, ?int $limit = null): array
    {
        $sql = 'SELECT r.*, t.name AS type_name FROM service_records r
                JOIN maintenance_types t ON t.id = r.maintenance_type_id
                WHERE r.vehicle_id = ?';
        $p = [$vehicleId];
        if (!$includeArchived) {
            $sql .= ' AND r.is_archived = 0';
        }
        if ($from) {
            $sql .= ' AND r.service_date >= ?';
            $p[] = $from;
        }
        if ($to) {
            $sql .= ' AND r.service_date <= ?';
            $p[] = $to;
        }
        $sql .= ' ORDER BY r.service_date DESC, r.odometer_km DESC, r.id DESC';
        if ($limit) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return Database::all($sql, $p);
    }

    /** Servis terakhir (tidak diarsipkan) per jenis perawatan, untuk satu kendaraan. */
    public static function lastByType(int $vehicleId): array
    {
        $rows = Database::all(
            'SELECT r.* FROM service_records r
             WHERE r.vehicle_id = ? AND r.is_archived = 0
             ORDER BY r.service_date DESC, r.odometer_km DESC, r.id DESC',
            [$vehicleId]
        );
        $last = [];
        foreach ($rows as $r) {
            $tid = (int) $r['maintenance_type_id'];
            if (!isset($last[$tid])) {
                $last[$tid] = $r;
            }
        }

        return $last;
    }

    public static function summary(int $vehicleId, ?string $from, ?string $to): array
    {
        $sql = 'SELECT COUNT(*) AS total, COALESCE(SUM(cost),0) AS total_cost FROM service_records WHERE vehicle_id = ? AND is_archived = 0';
        $p = [$vehicleId];
        if ($from) {
            $sql .= ' AND service_date >= ?';
            $p[] = $from;
        }
        if ($to) {
            $sql .= ' AND service_date <= ?';
            $p[] = $to;
        }

        return Database::one($sql, $p) ?? ['total' => 0, 'total_cost' => 0];
    }

    public static function summariesByUser(int $userId): array
    {
        return Database::all(
            'SELECT v.id AS vehicle_id, COUNT(r.id) AS total, COALESCE(SUM(r.cost), 0) AS total_cost,
                    MAX(r.service_date) AS latest_date
             FROM vehicles v
             LEFT JOIN service_records r ON r.vehicle_id = v.id AND r.is_archived = 0
             WHERE v.user_id = ? AND v.is_archived = 0
             GROUP BY v.id, v.name
             ORDER BY v.name',
            [$userId]
        );
    }

    public static function monthlySummaryByUser(int $userId): array
    {
        $months = 6;
        $start = (new \DateTimeImmutable('first day of this month'))
            ->modify('-' . ($months - 1) . ' months');
        $rows = Database::all(
            "SELECT DATE_FORMAT(r.service_date, '%Y-%m') AS month_key,
                    COUNT(*) AS total, COALESCE(SUM(r.cost), 0) AS total_cost
             FROM service_records r
             JOIN vehicles v ON v.id = r.vehicle_id
             WHERE v.user_id = ? AND v.is_archived = 0 AND r.is_archived = 0 AND r.service_date >= ?
             GROUP BY month_key
             ORDER BY month_key",
            [$userId, $start->format('Y-m-d')]
        );

        $byMonth = [];
        foreach ($rows as $row) {
            $byMonth[$row['month_key']] = $row;
        }

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $summary = [];
        for ($offset = 0; $offset < $months; $offset++) {
            $month = $start->modify('+' . $offset . ' months');
            $key = $month->format('Y-m');
            $row = $byMonth[$key] ?? [];
            $summary[] = [
                'label'      => $monthNames[(int) $month->format('n') - 1] . ' ' . $month->format('y'),
                'total'      => (int) ($row['total'] ?? 0),
                'total_cost' => (float) ($row['total_cost'] ?? 0),
            ];
        }

        return $summary;
    }
}
