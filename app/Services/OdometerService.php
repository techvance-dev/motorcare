<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Odometer;
use App\Models\Vehicle;

class OdometerService
{
    /**
     * Perbarui kilometer. Jika lebih kecil dari saat ini dianggap koreksi dan wajib beralasan (BR-13).
     * @return string|null pesan error, null jika sukses
     */
    public static function update(array $vehicle, int $newKm, ?string $reason): ?string
    {
        $current = (int) $vehicle['current_km'];

        if ($newKm === $current) {
            return 'Kilometer sama dengan nilai saat ini.';
        }
        $isCorrection = $newKm < $current;
        if ($isCorrection && ($reason === null || $reason === '')) {
            return 'Kilometer lebih kecil dari nilai saat ini. Isi alasan koreksi.';
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            Vehicle::setKm((int) $vehicle['id'], $newKm);
            Odometer::log((int) $vehicle['id'], $current, $newKm, $isCorrection ? 'correction' : 'manual', $reason ?: null);
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return null;
    }

    /** BR-05: setelah servis valid disimpan, naikkan km kendaraan bila km servis lebih besar. */
    public static function syncFromService(array $vehicle, int $serviceKm): void
    {
        $current = (int) $vehicle['current_km'];
        if ($serviceKm > $current) {
            Vehicle::setKm((int) $vehicle['id'], $serviceKm);
            Odometer::log((int) $vehicle['id'], $current, $serviceKm, 'service', 'Pembaruan otomatis dari catatan servis');
        }
    }
}
