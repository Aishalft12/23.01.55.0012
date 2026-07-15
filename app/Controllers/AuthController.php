<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\User;

class AuthController
{
    public function showLoginForm(): void
    {
        View::setLayout('guest');
        View::render('auth/login', [
            'title' => 'Masuk',
        ]);
    }

    public function login(): void
    {
        Csrf::verify();

        $validator = new Validator($_POST);
        $validator->required('username', 'Username')
                  ->required('password', 'Kata Sandi');

        if (!$validator->passes()) {
            View::withErrors($validator->errors());
            View::withInput();
            View::back();
        }

        $username = $_POST['username'];
        $password = $_POST['password'];

        $throttleKey = 'login_' . $_SERVER['REMOTE_ADDR'];

        if ($this->isThrottled($throttleKey)) {
            $seconds = $this->throttleAvailableIn($throttleKey);
            Session::setFlash('_error', "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.");
            View::withInput();
            View::back();
        }

        $user = User::findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->incrementThrottle($throttleKey);
            Session::setFlash('_error', 'Username atau kata sandi salah.');
            View::withInput();
            View::back();
        }

        $this->clearThrottle($throttleKey);

        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['name']);
        Session::set('user_email', $user['email']);
        Session::set('user_username', $user['username']);

        User::updateLastLogin($user['id']);

        Session::setFlash('_success', 'Selamat datang kembali, ' . $user['name'] . '!');
        View::redirect('/dashboard');
    }

    public function showRegisterForm(): void
    {
        View::setLayout('guest');
        View::render('auth/register', [
            'title' => 'Daftar',
        ]);
    }

    public function register(): void
    {
        Csrf::verify();

        $validator = new Validator($_POST);
        $validator->required('username', 'Username')
                  ->min('username', 3, 'Username')
                  ->max('username', 50, 'Username')
                  ->unique('username', 'users', 'username', 'Username')
                  ->required('name', 'Nama')
                  ->max('name', 255, 'Nama')
                  ->required('email', 'Email')
                  ->email('email', 'Email')
                  ->max('email', 255, 'Email')
                  ->unique('email', 'users', 'email', 'Email')
                  ->required('password', 'Kata Sandi')
                  ->password('password', 'Kata Sandi')
                  ->required('password_confirmation', 'Konfirmasi Kata Sandi')
                  ->matches('password_confirmation', 'password', 'Konfirmasi Kata Sandi', 'Kata Sandi');

        if (!$validator->passes()) {
            View::withErrors($validator->errors());
            View::withInput();
            View::back();
        }

        $userId = User::create([
            'username' => $_POST['username'],
            'name'     => $_POST['name'],
            'email'    => $_POST['email'],
            'password' => $_POST['password'],
        ]);

        Session::regenerate();
        Session::set('user_id', $userId);
        Session::set('user_username', $_POST['username']);
        Session::set('user_name', $_POST['name']);
        Session::set('user_email', $_POST['email']);

        Session::setFlash('_success', 'Akun berhasil dibuat! Selamat datang.');
        View::redirect('/dashboard');
    }

    public function logout(): void
    {
        Csrf::verify();
        Session::destroy();
        View::redirect('/login');
    }

    private function isThrottled(string $key): bool
    {
        $attempts = $this->getThrottleAttempts($key);
        return $attempts >= 5;
    }

    private function getThrottleAttempts(string $key): int
    {
        $db = Database::getInstance();
        $result = $db->fetch(
            "SELECT attempts, UNIX_TIMESTAMP() - UNIX_TIMESTAMP(updated_at) as elapsed
             FROM login_attempts WHERE ip_address = ? AND updated_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)",
            [$key]
        );

        if (!$result) {
            return 0;
        }

        return (int) $result['attempts'];
    }

    private function incrementThrottle(string $key): void
    {
        $db = Database::getInstance();
        $existing = $db->fetch(
            "SELECT id FROM login_attempts WHERE ip_address = ? AND updated_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)",
            [$key]
        );

        if ($existing) {
            $db->query(
                "UPDATE login_attempts SET attempts = attempts + 1, updated_at = NOW() WHERE id = ?",
                [$existing['id']]
            );
        } else {
            $db->insert('login_attempts', [
                'ip_address' => $key,
                'attempts'   => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function clearThrottle(string $key): void
    {
        $db = Database::getInstance();
        $db->delete('login_attempts', 'ip_address = ?', [$key]);
    }

    private function throttleAvailableIn(string $key): int
    {
        $db = Database::getInstance();
        $result = $db->fetch(
            "SELECT TIMESTAMPDIFF(SECOND, updated_at, DATE_ADD(NOW(), INTERVAL 15 MINUTE)) as remaining
             FROM login_attempts WHERE ip_address = ?",
            [$key]
        );

        return max(0, (int) ($result['remaining'] ?? 0));
    }
}
