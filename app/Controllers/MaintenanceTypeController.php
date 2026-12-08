<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\MaintenanceType;

class MaintenanceTypeController extends Controller
{
    public function index(): void
    {
        $uid = $this->requireAuth();
        $this->view('types/index', ['title' => 'Jenis perawatan', 'types' => MaintenanceType::listForUser($uid)]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('types/form', ['title' => 'Tambah jenis perawatan', 'type' => null]);
    }

    public function store(): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        [$d, $errors] = $this->validateType($uid, null);
        if ($errors) {
            $this->fail($errors, $_POST, 'maintenance-types/create');
        }
        MaintenanceType::create($uid, $d);
        flash('success', 'Jenis perawatan ditambahkan ke semua kendaraan Anda.');
        redirect('maintenance-types');
    }

    public function edit(int $id): void
    {
        $uid  = $this->requireAuth();
        $type = MaintenanceType::findOwned($id, $uid);
        if (!$type) {
            flash('warning', 'Jenis perawatan bawaan sistem tidak dapat diubah.');
            redirect('maintenance-types');
        }
        $this->view('types/form', ['title' => 'Ubah jenis perawatan', 'type' => $type]);
    }

    public function update(int $id): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        if (!MaintenanceType::findOwned($id, $uid)) {
            redirect('maintenance-types');
        }
        [$d, $errors] = $this->validateType($uid, $id);
        if ($errors) {
            $this->fail($errors, $_POST, 'maintenance-types/' . $id . '/edit');
        }
        MaintenanceType::update($id, $uid, $d);
        flash('success', 'Jenis perawatan diperbarui.');
        redirect('maintenance-types');
    }

    public function toggle(int $id): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        $type = MaintenanceType::findOwned($id, $uid);
        if ($type) {
            MaintenanceType::setActive($id, $uid, !(int) $type['is_active']);
            flash('success', 'Status jenis perawatan diubah.');
        }
        redirect('maintenance-types');
    }

    private function validateType(int $uid, ?int $ignoreId): array
    {
        $name = Validator::str($_POST, 'name');
        $desc = Validator::str($_POST, 'description');
        $kmRaw = Validator::str($_POST, 'interval_km');
        $moRaw = Validator::str($_POST, 'interval_months');
        $km = $kmRaw === '' ? null : Validator::nonNegInt($kmRaw);
        $mo = $moRaw === '' ? null : Validator::nonNegInt($moRaw);

        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Nama wajib diisi (maks. 100 karakter).';
        }
        if (mb_strlen($desc) > 255) {
            $errors['description'] = 'Maksimal 255 karakter.';
        }
        if (($kmRaw !== '' && ($km === null || $km < 1)) || ($moRaw !== '' && ($mo === null || $mo < 1 || $mo > 120))) {
            $errors['interval_km'] = 'Interval tidak valid (km >= 1; bulan 1-120).';
        }

        return [['name' => $name, 'description' => $desc === '' ? null : $desc, 'interval_km' => $km, 'interval_months' => $mo], $errors];
    }
}
