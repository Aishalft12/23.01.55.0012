<?php

namespace App\Middleware;

use App\Core\Session;
use App\Core\View;

class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Session::has('user_id')) {
            Session::setFlash('_warning', 'Silakan login terlebih dahulu.');
            View::redirect('/login');
        }
    }

    public static function guest(): void
    {
        if (Session::has('user_id')) {
            View::redirect('/dashboard');
        }
    }
}
