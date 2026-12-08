<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Vehicle;
use App\Services\ReminderService;

class DashboardController extends Controller
{
    public function index(): void
    {
        $uid = $this->requireAuth();

        $cards = [];
        $alerts = [];
        foreach (Vehicle::listByUser($uid) as $v) {
            $rows = ReminderService::forVehicle($v, $uid);
            $cards[] = ['vehicle' => $v, 'rows' => $rows, 'worst' => ReminderService::worstStatus($rows)];
            foreach ($rows as $r) {
                if (in_array($r['status'], ['overdue', 'warning'], true)) {
                    $alerts[] = ['vehicle' => $v, 'row' => $r];
                }
            }
        }
        // Terlambat dulu
        usort($alerts, static fn ($a, $b) => ($a['row']['status'] === 'overdue' ? 0 : 1) <=> ($b['row']['status'] === 'overdue' ? 0 : 1));

        $this->view('dashboard/index', ['title' => 'Dashboard', 'cards' => $cards, 'alerts' => $alerts]);
    }
}
