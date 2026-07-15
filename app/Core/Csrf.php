<?php

namespace App\Core;

class Csrf
{
    public static function generate(): string
    {
        $token = bin2hex(random_bytes(32));
        Session::set('_csrf_token', $token);
        return $token;
    }

    public static function token(): string
    {
        if (!Session::has('_csrf_token')) {
            self::generate();
        }
        return Session::get('_csrf_token');
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . self::token() . '">';
    }

    public static function validate(?string $token): bool
    {
        if (empty($token)) {
            return false;
        }

        $stored = Session::get('_csrf_token');

        if (empty($stored)) {
            return false;
        }

        return hash_equals($stored, $token);
    }

    public static function verify(): void
    {
        $token = $_POST['_csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

        if (!self::validate($token)) {
            Logger::warning('CSRF token mismatch', [
                'uri'    => $_SERVER['REQUEST_URI'] ?? '',
                'method' => $_SERVER['REQUEST_METHOD'] ?? '',
            ]);
            http_response_code(419);
            Session::setFlash('_error', 'Sesi berakhir. Silakan muat ulang halaman.');
            View::back();
        }
    }
}
