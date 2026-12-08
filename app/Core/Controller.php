<?php

namespace App\Core;

use App\Models\Vehicle;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    protected function requireAuth(): int
    {
        if (!Auth::check()) {
            flash('warning', 'Silakan login terlebih dahulu.');
            redirect('login');
        }

        return (int) Auth::id();
    }

    protected function requireGuest(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['_csrf'] ?? '';
        if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
            http_response_code(419);
            View::render('errors/419', ['title' => 'Sesi kedaluwarsa']);
            exit;
        }
    }

    /** Ambil kendaraan milik user yang login; 404 jika bukan miliknya (BR-18). */
    protected function ownedVehicle(int $vehicleId, int $userId): array
    {
        $vehicle = Vehicle::findOwned($vehicleId, $userId);
        if ($vehicle === null) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Kendaraan tidak ditemukan']);
            exit;
        }

        return $vehicle;
    }

    protected function fail(array $errors, array $old, string $back): void
    {
        with_errors($errors);
        with_old($old);
        redirect($back);
    }
}
