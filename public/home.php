<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Session.php';
require_once __DIR__ . '/../app/Core/Csrf.php';
require_once __DIR__ . '/../app/Core/Validator.php';
require_once __DIR__ . '/../app/Core/View.php';
require_once __DIR__ . '/../app/Core/Logger.php';
require_once __DIR__ . '/../app/Core/Paginator.php';
require_once __DIR__ . '/../app/Core/Router.php';

require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Menu.php';
require_once __DIR__ . '/../app/Models/Customer.php';
require_once __DIR__ . '/../app/Models/Order.php';
require_once __DIR__ . '/../app/Models/OrderItem.php';
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/MenuController.php';
require_once __DIR__ . '/../app/Controllers/PesananController.php';
require_once __DIR__ . '/../app/Controllers/LaporanController.php';
require_once __DIR__ . '/../app/Controllers/ProfilController.php';
require_once __DIR__ . '/../app/Controllers/PelangganController.php';
require_once __DIR__ . '/../app/Controllers/KategoriController.php';
require_once __DIR__ . '/../app/Models/Laporan.php';
require_once __DIR__ . '/../app/Models/Kategori.php';
require_once __DIR__ . '/../app/Models/UmkmProfile.php';

use App\Core\Router;
use App\Core\Session;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\MenuController;
use App\Controllers\PesananController;
use App\Controllers\ProfilController;
use App\Controllers\LaporanController;
use App\Controllers\PelangganController;
use App\Controllers\KategoriController;
use App\Middleware\AuthMiddleware;

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.use_only_cookies', '1');

use App\Core\Logger;

Logger::init();

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    Logger::error("PHP Error: {$message}", ['file' => $file, 'line' => $line]);
    return false;
});

set_exception_handler(function (\Throwable $e): void {
    Logger::error("Uncaught Exception: " . $e->getMessage(), [
        'file'  => $e->getFile(),
        'line'  => $e->getLine(),
        'trace' => $e->getTraceAsString(),
    ]);

    if (!APP_DEBUG) {
        http_response_code(500);
        require VIEW_PATH . '/errors/500.php';
        exit;
    }
});

Session::start();

Router::addGlobalMiddleware(function () {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

    $csp = "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data:; font-src 'self' https://fonts.gstatic.com; connect-src 'self'";
    header('Content-Security-Policy: ' . $csp);
});

Router::get('/', function () {
    if (\App\Core\Session::has('user_id')) {
        \App\Core\View::redirect('/dashboard');
    }
    \App\Core\View::redirect('/login');
});

Router::get('/login', [AuthController::class, 'showLoginForm'], [function () { AuthMiddleware::guest(); }]);
Router::post('/login', [AuthController::class, 'login'], [function () { AuthMiddleware::guest(); }]);
Router::get('/register', [AuthController::class, 'showRegisterForm'], [function () { AuthMiddleware::guest(); }]);
Router::post('/register', [AuthController::class, 'register'], [function () { AuthMiddleware::guest(); }]);
Router::post('/logout', [AuthController::class, 'logout']);

Router::get('/dashboard', [DashboardController::class, 'index'], [function () { AuthMiddleware::handle(); }]);

Router::get('/menu', [MenuController::class, 'index'], [function () { AuthMiddleware::handle(); }]);
Router::get('/menu/tambah', [MenuController::class, 'create'], [function () { AuthMiddleware::handle(); }]);
Router::post('/menu/tambah', [MenuController::class, 'store'], [function () { AuthMiddleware::handle(); }]);
Router::get('/menu/{id}/edit', [MenuController::class, 'edit'], [function () { AuthMiddleware::handle(); }]);
Router::post('/menu/{id}/edit', [MenuController::class, 'update'], [function () { AuthMiddleware::handle(); }]);
Router::post('/menu/{id}/hapus', [MenuController::class, 'destroy'], [function () { AuthMiddleware::handle(); }]);

Router::get('/pesanan', [PesananController::class, 'index'], [function () { AuthMiddleware::handle(); }]);
Router::get('/pesanan/tambah', [PesananController::class, 'create'], [function () { AuthMiddleware::handle(); }]);
Router::post('/pesanan/tambah', [PesananController::class, 'store'], [function () { AuthMiddleware::handle(); }]);
Router::get('/pesanan/{id}', [PesananController::class, 'detail'], [function () { AuthMiddleware::handle(); }]);
Router::post('/pesanan/{id}/status', [PesananController::class, 'updateStatus'], [function () { AuthMiddleware::handle(); }]);
Router::get('/api/menu/{id}', [PesananController::class, 'getMenuJson'], [function () { AuthMiddleware::handle(); }]);

Router::get('/laporan', [LaporanController::class, 'index'], [function () { AuthMiddleware::handle(); }]);
Router::get('/laporan/pdf', [LaporanController::class, 'pdf'], [function () { AuthMiddleware::handle(); }]);
Router::get('/api/laporan/grafik', [LaporanController::class, 'grafikJson'], [function () { AuthMiddleware::handle(); }]);
Router::get('/laporan/export', [LaporanController::class, 'exportCsv'], [function () { AuthMiddleware::handle(); }]);

Router::get('/profil', [ProfilController::class, 'index'], [function () { AuthMiddleware::handle(); }]);
Router::get('/profil/edit', [ProfilController::class, 'edit'], [function () { AuthMiddleware::handle(); }]);
Router::post('/profil/edit', [ProfilController::class, 'update'], [function () { AuthMiddleware::handle(); }]);

Router::get('/pelanggan', [PelangganController::class, 'index'], [function () { AuthMiddleware::handle(); }]);
Router::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'], [function () { AuthMiddleware::handle(); }]);
Router::post('/pelanggan/{id}/edit', [PelangganController::class, 'update'], [function () { AuthMiddleware::handle(); }]);
Router::post('/pelanggan/{id}/hapus', [PelangganController::class, 'destroy'], [function () { AuthMiddleware::handle(); }]);

Router::get('/kategori', [KategoriController::class, 'index'], [function () { AuthMiddleware::handle(); }]);
Router::post('/kategori/tambah', [KategoriController::class, 'store'], [function () { AuthMiddleware::handle(); }]);
Router::post('/kategori/{id}/edit', [KategoriController::class, 'update'], [function () { AuthMiddleware::handle(); }]);
Router::post('/kategori/{id}/hapus', [KategoriController::class, 'destroy'], [function () { AuthMiddleware::handle(); }]);

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

try {
    Router::dispatch($method, $uri);
} catch (\Throwable $e) {
    Logger::error("Router Error: " . $e->getMessage(), [
        'file'  => $e->getFile(),
        'line'  => $e->getLine(),
        'trace' => $e->getTraceAsString(),
    ]);

    if (APP_DEBUG) {
        echo '<h1>Error</h1>';
        echo '<p>' . $e->getMessage() . '</p>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
    } else {
        http_response_code(500);
        require VIEW_PATH . '/errors/500.php';
    }
}
