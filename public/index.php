<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require dirname(__DIR__) . '/src/Support/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\SessionController;
use App\Controllers\CounsellorController;
use App\Controllers\ClientController;
use App\Controllers\UserController;
use App\Controllers\ApiController;

/* Base path for the project in XAMPP */
$BASE = '/online-mental-health/public';

$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';

if ($BASE !== '' && str_starts_with($path, $BASE)) {
    $path = substr($path, strlen($BASE));
}

$path = rtrim($path, '/');
if ($path === '' || $path === '/index.php') {
    $path = '/';
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$routes = [
    /* ── Home / Landing ── */
    '/'                     => [HomeController::class,       'index'],

    /* ── Authentication ── */
    '/login'                => [AuthController::class,       $method === 'POST' ? 'login' : 'loginForm'],
    '/register'             => [AuthController::class,       $method === 'POST' ? 'register' : 'registerForm'],
    '/logout'               => [AuthController::class,       'logout'],

    /* ── Therapy Sessions ── */
    '/sessions'             => [SessionController::class,    'index'],
    '/sessions/save'        => [SessionController::class,    'save'],
    '/sessions/delete'      => [SessionController::class,    'delete'],
    '/sessions/notes'       => [SessionController::class,    'updateNotes'],
    '/sessions/status'      => [SessionController::class,    'updateStatus'],

    /* ── Counsellors ── */
    '/counsellors'          => [CounsellorController::class, 'index'],
    '/counsellors/save'     => [CounsellorController::class, 'save'],
    '/counsellors/delete'   => [CounsellorController::class, 'delete'],

    /* ── Clients ── */
    '/clients'              => [ClientController::class,     'index'],
    '/clients/save'         => [ClientController::class,     'save'],
    '/clients/delete'       => [ClientController::class,     'delete'],

    /* ── Users (Role & Accounts) ── */
    '/users'                => [UserController::class,       'index'],
    '/users/save'           => [UserController::class,       'save'],
    '/users/delete'         => [UserController::class,       'delete'],

    /* ── Async JSON API Endpoints ── */
    '/api/search/sessions'    => [ApiController::class,      'searchSessions'],
    '/api/search/counsellors' => [ApiController::class,      'searchCounsellors'],
    '/api/search/clients'     => [ApiController::class,      'searchClients'],
    '/api/session-notes'      => [ApiController::class,      'getSessionNotes'],
    '/api/quick-book'         => [ApiController::class,      'quickBook'],
];

if (!isset($routes[$path])) {
    http_response_code(404);
    echo "<!doctype html><html><head><meta charset='utf-8'><title>404 Not Found — MindCare</title>
    <style>
      body { font-family: system-ui, sans-serif; background: #f0fdfa; color: #0f766e; display: flex; align-items: center; justify-content: center; min-height: 80vh; text-align: center; }
      .box { background: #fff; padding: 3rem 2rem; border-radius: 1rem; border: 1px solid #ccfbf1; max-width: 480px; box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
      h1 { font-size: 3rem; margin: 0; color: #0f766e; }
      p { color: #64748b; margin: 1rem 0 1.5rem; }
      a { display: inline-block; background: #0f766e; color: #fff; text-decoration: none; padding: .65rem 1.4rem; border-radius: 8px; font-weight: 600; }
    </style></head><body>
    <div class='box'>
      <h1>404</h1>
      <p>The page you requested was not found or has been moved.</p>
      <a href='{$BASE}/'>Back to MindCare</a>
    </div></body></html>";
    exit;
}

[$class, $action] = $routes[$path];
(new $class())->$action();
