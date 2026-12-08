<?php

namespace App\Services;

use App\Models\MaintenanceSetting;
use App\Models\Odometer;
use App\Models\ServiceRecord;

/**
 * Perhitungan status perawatan berbasis kilometer dan/atau waktu.
 * Aturan: BR-08 (yang tercapai lebih dulu), BR-09 (nonaktif diabaikan),
 * BR-10 (tanpa riwayat tidak dihitung), BR-12 (estimasi dibedakan dari aktual).
 */
class ReminderService
{
    private const ORDER = ['ok' => 0, 'warning' => 1, 'overdue' => 2];

    /**
     * @return array<int,array> daftar status per jenis perawatan aktif
     */
    public static function forVehicle(array $vehicle, int $userId): array
    {
        $settings = MaintenanceSetting::forVehicle((int) $vehicle['id'], $userId);
        $last     = ServiceRecord::lastByType((int) $vehicle['id']);
        $rate     = self::kmPerDay((int) $vehicle['id']);

        $result = [];
        foreach ($settings as $s) {
            if (!(int) $s['is_active']) {
                continue; // BR-09
            }
            $result[] = self::evaluate($vehicle, $s, $last[(int) $s['type_id']] ?? null, $rate);
        }

        // Urutkan: terlambat, mendekati, aman, belum ada riwayat
        $rank = ['overdue' => 0, 'warning' => 1, 'ok' => 2, 'no_history' => 3];
        usort($result, static fn ($a, $b) => [$rank[$a['status']], $a['type_name']] <=> [$rank[$b['status']], $b['type_name']]);

        return $result;
    }

    public static function evaluate(array $vehicle, array $setting, ?array $last, ?float $kmPerDay): array
    {
        $cfg = config('reminder');

        $row = [
            'type_id'         => (int) $setting['type_id'],
            'type_name'       => $setting['type_name'],
            'interval_km'     => $setting['interval_km'] !== null ? (int) $setting['interval_km'] : null,
            'interval_months' => $setting['interval_months'] !== null ? (int) $setting['interval_months'] : null,
            'last_date'       => null,
            'last_km'         => null,
            'next_km'         => null,
            'next_date'       => null,
            'remaining_km'    => null,
            'remaining_days'  => null,
            'estimate_days'   => null,
            'status'          => 'no_history',
            'trigger'         => null,
        ];

        if ($last === null) {
            return $row; // BR-10
        }
        if ($row['interval_km'] === null && $row['interval_months'] === null) {
            $row['last_date'] = $last['service_date'];
            $row['last_km']   = (int) $last['odometer_km'];
            $row['status']    = 'no_history';

            return $row;
        }

        $row['last_date'] = $last['service_date'];
        $row['last_km']   = (int) $last['odometer_km'];

        $status  = 'ok';
        $trigger = null;

        if ($row['interval_km'] !== null && $row['interval_km'] > 0) {
            $row['next_km']       = $row['last_km'] + $row['interval_km'];
            $row['remaining_km']  = $row['next_km'] - (int) $vehicle['current_km'];
            $kmStatus = $row['remaining_km'] < 0 ? 'overdue'
                : ($row['remaining_km'] <= $cfg['warning_km'] ? 'warning' : 'ok');
            if (self::ORDER[$kmStatus] > self::ORDER[$status]) {
                $status  = $kmStatus;
                $trigger = 'km';
            }
        }

        if ($row['interval_months'] !== null && $row['interval_months'] > 0) {
            $next = new \DateTime($last['service_date']);
            $next->modify('+' . $row['interval_months'] . ' months');
            $row['next_date'] = $next->format('Y-m-d');

            $today = new \DateTime('today');
            $diff  = (int) $today->diff($next)->format('%r%a'); // negatif jika lewat
            $row['remaining_days'] = $diff;
            $dStatus = $diff < 0 ? 'overdue' : ($diff <= $cfg['warning_days'] ? 'warning' : 'ok');
            if (self::ORDER[$dStatus] > self::ORDER[$status]) {
                $status  = $dStatus;
                $trigger = 'date';
            } elseif ($dStatus === $status && $trigger === null && $status !== 'ok') {
                $trigger = 'date';
            }
        }

        // Estimasi hari menuju batas km (BR-12): hanya jika data memadai
        if ($row['remaining_km'] !== null && $row['remaining_km'] > 0 && $kmPerDay !== null && $kmPerDay > 0) {
            $row['estimate_days'] = (int) ceil($row['remaining_km'] / $kmPerDay);
        }

        $row['status']  = $status;
        $row['trigger'] = $trigger;

        return $row;
    }

    /** Rata-rata km/hari dari riwayat odometer; null jika data tidak cukup. */
    public static function kmPerDay(int $vehicleId): ?float
    {
        $pts = Odometer::points($vehicleId);
        if (count($pts) < 2) {
            return null;
        }
        $first = $pts[0];
        $last  = $pts[count($pts) - 1];
        $days  = (strtotime($last['recorded_at']) - strtotime($first['recorded_at'])) / 86400;
        $km    = (int) $last['new_km'] - (int) $first['new_km'];

        if ($days < (int) config('reminder')['estimate_min_days'] || $km <= 0) {
            return null;
        }

        return $km / $days;
    }

    public static function worstStatus(array $rows): string
    {
        $worst = 'ok';
        $has   = false;
        foreach ($rows as $r) {
            if (isset(self::ORDER[$r['status']])) {
                $has = true;
                if (self::ORDER[$r['status']] > self::ORDER[$worst]) {
                    $worst = $r['status'];
                }
            }
        }

        return $has ? $worst : 'no_history';
    }
}
