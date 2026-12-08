<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\User;
use App\Services\DemoAccountService;

class AuthController extends Controller
{
    public function home(): void
    {
        redirect(Auth::check() ? 'dashboard' : 'login');
    }

    public function showLogin(): void
    {
        $this->requireGuest();
        $demo = [];
        if (DemoAccountService::enabled()) {
            try {
                DemoAccountService::ensure();
                $demo = DemoAccountService::accounts();
            } catch (\Throwable $e) {
                $demo = []; // database belum dipasang; abaikan
            }
        }
        $this->view('auth/login', ['title' => 'Masuk', 'demoAccounts' => $demo]);
    }

    public function login(): void
    {
        $this->requireGuest();
        $this->verifyCsrf();

        $email = strtolower(Validator::str($_POST, 'email'));
        $pass  = (string) ($_POST['password'] ?? '');

        // Pembatasan percobaan sederhana per sesi
        $_SESSION['_attempts'] = $_SESSION['_attempts'] ?? ['n' => 0, 't' => time()];
        if (time() - $_SESSION['_attempts']['t'] > 300) {
            $_SESSION['_attempts'] = ['n' => 0, 't' => time()];
        }
        if ($_SESSION['_attempts']['n'] >= 5) {
            $this->fail(['email' => 'Terlalu banyak percobaan. Coba lagi dalam beberapa menit.'], ['email' => $email], 'login');
        }

        $user = $email !== '' ? User::findByEmail($email) : null;
        // Hash dummy agar waktu respons relatif seragam
        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringforsaleuseuseusesomesillystringfore';
        $ok   = password_verify($pass, $hash) && $user !== null;

        if (!$ok) {
            $_SESSION['_attempts']['n']++;
            $this->fail(['email' => 'Email atau kata sandi salah.'], ['email' => $email], 'login');
        }

        unset($_SESSION['_attempts']);
        Auth::login($user);
        flash('success', 'Selamat datang, ' . $user['name'] . '!');
        redirect('dashboard');
    }

    public function showRegister(): void
    {
        $this->requireGuest();
        $this->view('auth/register', ['title' => 'Daftar']);
    }

    public function register(): void
    {
        $this->requireGuest();
        $this->verifyCsrf();

        $name  = Validator::str($_POST, 'name');
        $email = strtolower(Validator::str($_POST, 'email'));
        $pass  = (string) ($_POST['password'] ?? '');
        $pass2 = (string) ($_POST['password_confirm'] ?? '');

        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Nama wajib diisi (maks. 100 karakter).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif (User::findByEmail($email)) {
            $errors['email'] = 'Email sudah terdaftar.';
        }
        if (strlen($pass) < 8) {
            $errors['password'] = 'Kata sandi minimal 8 karakter.';
        }
        if ($pass !== $pass2) {
            $errors['password_confirm'] = 'Konfirmasi kata sandi tidak cocok.';
        }
        if ($errors) {
            $this->fail($errors, ['name' => $name, 'email' => $email], 'register');
        }

        $id = User::create($name, $email, $pass);
        Auth::login(['id' => $id, 'name' => $name]);
        flash('success', 'Akun berhasil dibuat. Tambahkan kendaraan pertama Anda.');
        redirect('vehicles/create');
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        Auth::logout();
        session_start();
        flash('info', 'Anda telah keluar.');
        redirect('login');
    }
}
