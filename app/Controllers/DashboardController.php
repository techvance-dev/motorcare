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
        $summary = ['vehicles' => 0, 'overdue' => 0, 'warning' => 0, 'ok' => 0, 'no_history' => 0];
        foreach (Vehicle::listByUser($uid) as $v) {
            $rows = ReminderService::forVehicle($v, $uid);
            $cards[] = ['vehicle' => $v, 'rows' => $rows, 'worst' => ReminderService::worstStatus($rows)];
            foreach ($rows as $r) {
                $summary[$r['status']]++;
                if (in_array($r['status'], ['overdue', 'warning'], true)) {
                    $alerts[] = ['vehicle' => $v, 'row' => $r];
                }
            }
        }
        $summary['vehicles'] = count($cards);
        // Terlambat dulu
        usort($alerts, static fn ($a, $b) => ($a['row']['status'] === 'overdue' ? 0 : 1) <=> ($b['row']['status'] === 'overdue' ? 0 : 1));

        $this->view('dashboard/index', ['title' => 'Dashboard', 'cards' => $cards, 'alerts' => $alerts, 'summary' => $summary]);
    }
}
