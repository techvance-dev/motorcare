<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\MaintenanceSetting;
use App\Models\Odometer;
use App\Models\ServiceRecord;
use App\Models\Vehicle;
use App\Services\OdometerService;
use App\Services\ReminderService;

class VehicleController extends Controller
{
    public function index(): void
    {
        $uid = $this->requireAuth();
        $this->view('vehicles/index', [
            'title'    => 'Kendaraan',
            'vehicles' => Vehicle::listByUser($uid),
            'archived' => Vehicle::listByUser($uid, true),
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('vehicles/form', ['title' => 'Tambah kendaraan', 'vehicle' => null]);
    }

    public function store(): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();

        [$data, $errors] = $this->validateVehicle(true);
        if ($errors) {
            $this->fail($errors, $_POST, 'vehicles/create');
        }

        $id = Vehicle::create($uid, $data);
        flash('success', 'Kendaraan ditambahkan. Atur interval perawatan sesuai buku manual.');
        redirect('vehicles/' . $id . '/settings');
    }

    public function show(int $id): void
    {
        $uid = $this->requireAuth();
        $v   = $this->ownedVehicle($id, $uid);

        $this->view('vehicles/show', [
            'title'    => $v['name'],
            'vehicle'  => $v,
            'rows'     => ReminderService::forVehicle($v, $uid),
            'services' => ServiceRecord::listForVehicle($id, null, null, false, 5),
            'odometer' => Odometer::history($id, 5),
        ]);
    }

    public function edit(int $id): void
    {
        $uid = $this->requireAuth();
        $this->view('vehicles/form', ['title' => 'Ubah kendaraan', 'vehicle' => $this->ownedVehicle($id, $uid)]);
    }

    public function update(int $id): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        $this->ownedVehicle($id, $uid);

        [$data, $errors] = $this->validateVehicle(false);
        if ($errors) {
            $this->fail($errors, $_POST, 'vehicles/' . $id . '/edit');
        }

        Vehicle::update($id, $uid, $data);
        flash('success', 'Data kendaraan diperbarui.');
        redirect('vehicles/' . $id);
    }

    public function archive(int $id): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        $v = $this->ownedVehicle($id, $uid);

        $archive = !(int) $v['is_archived'];
        Vehicle::setArchived($id, $uid, $archive);
        flash('success', $archive ? 'Kendaraan diarsipkan. Riwayat tetap tersimpan.' : 'Kendaraan diaktifkan kembali.');
        redirect($archive ? 'vehicles' : 'vehicles/' . $id);
    }

    // ---- Odometer ----

    public function odometer(int $id): void
    {
        $uid = $this->requireAuth();
        $v   = $this->ownedVehicle($id, $uid);
        $this->view('vehicles/odometer', [
            'title'   => 'Kilometer - ' . $v['name'],
            'vehicle' => $v,
            'history' => Odometer::history($id, 100),
        ]);
    }

    public function updateOdometer(int $id): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        $v = $this->ownedVehicle($id, $uid);

        $km     = Validator::nonNegInt(Validator::str($_POST, 'km'));
        $reason = Validator::str($_POST, 'reason');

        if ($km === null) {
            $this->fail(['km' => 'Kilometer harus berupa angka bulat >= 0.'], $_POST, 'vehicles/' . $id . '/odometer');
        }
        if (mb_strlen($reason) > 255) {
            $this->fail(['reason' => 'Alasan maksimal 255 karakter.'], $_POST, 'vehicles/' . $id . '/odometer');
        }

        $err = OdometerService::update($v, $km, $reason);
        if ($err !== null) {
            $this->fail(['km' => $err], $_POST, 'vehicles/' . $id . '/odometer');
        }

        flash('success', 'Kilometer diperbarui menjadi ' . format_km($km) . '.');
        redirect('vehicles/' . $id);
    }

    // ---- Pengaturan interval per kendaraan ----

    public function settings(int $id): void
    {
        $uid = $this->requireAuth();
        $v   = $this->ownedVehicle($id, $uid);
        $this->view('vehicles/settings', [
            'title'    => 'Interval perawatan - ' . $v['name'],
            'vehicle'  => $v,
            'settings' => MaintenanceSetting::forVehicle($id, $uid),
        ]);
    }

    public function saveSettings(int $id): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        $this->ownedVehicle($id, $uid);

        $km     = $_POST['interval_km'] ?? [];
        $months = $_POST['interval_months'] ?? [];
        $active = $_POST['active'] ?? [];
        $errors = [];
        $toSave = [];

        foreach (MaintenanceSetting::forVehicle($id, $uid) as $s) {
            $tid = (int) $s['type_id'];
            $kmRaw = is_array($km) && isset($km[$tid]) && is_string($km[$tid]) ? trim($km[$tid]) : '';
            $moRaw = is_array($months) && isset($months[$tid]) && is_string($months[$tid]) ? trim($months[$tid]) : '';

            $kmVal = $kmRaw === '' ? null : Validator::nonNegInt($kmRaw);
            $moVal = $moRaw === '' ? null : Validator::nonNegInt($moRaw);
            $isActive = is_array($active) && isset($active[$tid]);

            if (($kmRaw !== '' && ($kmVal === null || $kmVal < 1)) || ($moRaw !== '' && ($moVal === null || $moVal < 1 || $moVal > 120))) {
                $errors['row_' . $tid] = 'Interval tidak valid untuk "' . $s['type_name'] . '" (km >= 1; bulan 1-120).';
                continue;
            }
            if ($isActive && $kmVal === null && $moVal === null) {
                $errors['row_' . $tid] = '"' . $s['type_name'] . '" aktif tetapi belum ada interval km atau bulan.';
                continue;
            }
            $toSave[] = [$tid, $kmVal, $moVal, $isActive];
        }

        if ($errors) {
            $this->fail($errors, $_POST, 'vehicles/' . $id . '/settings');
        }
        foreach ($toSave as [$tid, $kmVal, $moVal, $isActive]) {
            MaintenanceSetting::save($id, $tid, $kmVal, $moVal, $isActive);
        }

        // BR-11: catatan servis historis tidak diubah
        flash('success', 'Pengaturan interval disimpan. Riwayat servis tidak berubah.');
        redirect('vehicles/' . $id);
    }

    private function validateVehicle(bool $withKm): array
    {
        $d = [
            'name'         => Validator::str($_POST, 'name'),
            'brand'        => Validator::str($_POST, 'brand'),
            'model'        => Validator::str($_POST, 'model'),
            'plate_number' => strtoupper(Validator::str($_POST, 'plate_number')),
            'year'         => Validator::nonNegInt(Validator::str($_POST, 'year')),
            'current_km'   => 0,
        ];
        $errors = [];

        foreach (['name' => 100, 'brand' => 60, 'model' => 60] as $f => $max) {
            if ($d[$f] === '' || mb_strlen($d[$f]) > $max) {
                $errors[$f] = 'Wajib diisi (maks. ' . $max . ' karakter).';
            }
        }
        $maxYear = (int) date('Y') + 1;
        if ($d['year'] === null || $d['year'] < 1980 || $d['year'] > $maxYear) {
            $errors['year'] = 'Tahun harus antara 1980 dan ' . $maxYear . '.';
        }
        if ($d['plate_number'] !== '' && mb_strlen($d['plate_number']) > 20) {
            $errors['plate_number'] = 'Plat nomor maksimal 20 karakter.';
        }
        $d['plate_number'] = $d['plate_number'] === '' ? null : $d['plate_number'];

        if ($withKm) {
            $km = Validator::nonNegInt(Validator::str($_POST, 'current_km'));
            if ($km === null) {
                $errors['current_km'] = 'Kilometer awal harus berupa angka bulat >= 0.';
            } else {
                $d['current_km'] = $km;
            }
        }

        return [$d, $errors];
    }
}
