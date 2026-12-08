<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\ServiceRecord;
use App\Models\Vehicle;

class ReportController extends Controller
{
    public function vehicle(int $vid): void
    {
        $uid = $this->requireAuth();
        $v   = $this->ownedVehicle($vid, $uid);

        $from = Validator::validDate(trim((string) ($_GET['from'] ?? '')));
        $to   = Validator::validDate(trim((string) ($_GET['to'] ?? '')));
        if ($from && $to && $from > $to) {
            [$from, $to] = [$to, $from];
        }

        $this->view('reports/vehicle', [
            'title'    => 'Laporan - ' . $v['name'],
            'vehicle'  => $v,
            'from'     => $from,
            'to'       => $to,
            'services' => ServiceRecord::listForVehicle($vid, $from, $to),
            'summary'  => ServiceRecord::summary($vid, $from, $to),
        ]);
    }

    public function index(): void
    {
        $uid = $this->requireAuth();
        $summaries = [];
        foreach (ServiceRecord::summariesByUser($uid) as $summary) {
            $summaries[(int) $summary['vehicle_id']] = $summary;
        }

        $this->view('reports/index', [
            'title'     => 'Laporan',
            'vehicles'  => Vehicle::listByUser($uid),
            'summaries' => $summaries,
            'monthlySummary' => ServiceRecord::monthlySummaryByUser($uid),
        ]);
    }
}
