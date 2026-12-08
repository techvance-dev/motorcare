<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\MaintenanceType;
use App\Models\ServiceRecord;
use App\Services\OdometerService;

class ServiceController extends Controller
{
    public function index(int $vid): void
    {
        $uid = $this->requireAuth();
        $v   = $this->ownedVehicle($vid, $uid);
        $this->view('services/index', [
            'title'    => 'Riwayat servis - ' . $v['name'],
            'vehicle'  => $v,
            'services' => ServiceRecord::listForVehicle($vid, null, null, true),
        ]);
    }

    public function create(int $vid): void
    {
        $uid = $this->requireAuth();
        $v   = $this->ownedVehicle($vid, $uid);
        $this->view('services/form', [
            'title'   => 'Catat servis - ' . $v['name'],
            'vehicle' => $v,
            'types'   => MaintenanceType::listForUser($uid, true),
        ]);
    }

    public function store(int $vid): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        $v = $this->ownedVehicle($vid, $uid);

        $typeId   = (int) ($_POST['maintenance_type_id'] ?? 0);
        $date     = Validator::pastDate(Validator::str($_POST, 'service_date'));
        $km       = Validator::nonNegInt(Validator::str($_POST, 'odometer_km'));
        $costRaw  = Validator::str($_POST, 'cost');
        $workshop = Validator::str($_POST, 'workshop');
        $notes    = Validator::str($_POST, 'notes');

        $errors = [];
        if (!MaintenanceType::findAccessible($typeId, $uid)) {
            $errors['maintenance_type_id'] = 'Pilih jenis perawatan.';
        }
        if ($date === null) {
            $errors['service_date'] = 'Tanggal tidak valid atau di masa depan.';
        }
        if ($km === null) {
            $errors['odometer_km'] = 'Kilometer servis harus angka bulat >= 0.';
        }
        $cost = null;
        if ($costRaw !== '') {
            $cost = Validator::nonNegInt($costRaw);
            if ($cost === null) {
                $errors['cost'] = 'Biaya harus angka >= 0.';
            }
        }
        if (mb_strlen($workshop) > 120) {
            $errors['workshop'] = 'Maksimal 120 karakter.';
        }
        if (mb_strlen($notes) > 500) {
            $errors['notes'] = 'Maksimal 500 karakter.';
        }
        if ($errors) {
            $this->fail($errors, $_POST, 'vehicles/' . $vid . '/services/create');
        }

        ServiceRecord::create([
            'vehicle_id'  => $vid,
            'type_id'     => $typeId,
            'service_date' => $date,
            'odometer_km' => $km,
            'cost'        => $cost,
            'workshop'    => $workshop === '' ? null : $workshop,
            'notes'       => $notes === '' ? null : $notes,
        ]);
        OdometerService::syncFromService($v, $km); // BR-05

        flash('success', 'Catatan servis disimpan.');
        redirect('vehicles/' . $vid);
    }

    public function archive(int $vid, int $id): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();
        $this->ownedVehicle($vid, $uid);

        $rec = ServiceRecord::find($id, $vid);
        if ($rec) {
            $archive = !(int) $rec['is_archived'];
            ServiceRecord::setArchived($id, $vid, $archive);
            flash('success', $archive ? 'Catatan diarsipkan (tidak dihitung dalam jadwal).' : 'Catatan dipulihkan.');
        }
        redirect('vehicles/' . $vid . '/services');
    }
}
