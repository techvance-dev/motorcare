<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\User;

class ProfileController extends Controller
{
    public function show(): void
    {
        $uid = $this->requireAuth();
        $this->view('profile/show', ['title' => 'Profil', 'user' => User::find($uid)]);
    }

    public function update(): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();

        $name  = Validator::str($_POST, 'name');
        $email = strtolower(Validator::str($_POST, 'email'));

        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Nama wajib diisi (maks. 100 karakter).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $errors['email'] = 'Format email tidak valid.';
        } else {
            $other = User::findByEmail($email);
            if ($other && (int) $other['id'] !== $uid) {
                $errors['email'] = 'Email sudah dipakai akun lain.';
            }
        }
        if ($errors) {
            $this->fail($errors, ['name' => $name, 'email' => $email], 'profile');
        }

        User::updateProfile($uid, $name, $email);
        $_SESSION['user_name'] = $name;
        flash('success', 'Profil diperbarui.');
        redirect('profile');
    }

    public function updatePassword(): void
    {
        $uid = $this->requireAuth();
        $this->verifyCsrf();

        $cur  = (string) ($_POST['current_password'] ?? '');
        $new  = (string) ($_POST['new_password'] ?? '');
        $new2 = (string) ($_POST['new_password_confirm'] ?? '');

        $user = User::find($uid);
        $errors = [];
        if (!$user || !password_verify($cur, $user['password_hash'])) {
            $errors['current_password'] = 'Kata sandi saat ini salah.';
        }
        if (strlen($new) < 8) {
            $errors['new_password'] = 'Kata sandi baru minimal 8 karakter.';
        }
        if ($new !== $new2) {
            $errors['new_password_confirm'] = 'Konfirmasi tidak cocok.';
        }
        if ($errors) {
            $this->fail($errors, [], 'profile');
        }

        User::updatePassword($uid, $new);
        session_regenerate_id(true);
        flash('success', 'Kata sandi berhasil diubah.');
        redirect('profile');
    }
}
