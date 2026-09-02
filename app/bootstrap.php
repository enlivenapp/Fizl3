<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/Fizl3/Fizl3
 */

declare(strict_types=1);

use Fizl\Core\Database;
use Fizl\Core\Auth;
use Fizl\Models\Page;
use Fizl\Models\Setting;
use Fizl\Controllers\AuthController;
use Fizl\Controllers\AdminController;
use Fizl\Controllers\PageController;
use Fizl\Middleware\AuthMiddleware;
use Fizl\Core\PluginLoader;
use Enlivenapp\Vision\Engine;

// ---------------------------------------------------------------------------
// Config & Session
// ---------------------------------------------------------------------------

$config = require __DIR__ . '/../config/config.php';

$isSecureRequest = (
    (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
    || (
        !empty($_SERVER['HTTP_X_FORWARDED_PROTO'])
        && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https'
    )
);

session_set_cookie_params([
    'httponly' => true,
    'secure' => $isSecureRequest,
    'samesite' => 'Lax',
]);
session_start();

// Session timeout -12 hours from last activity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > 43200) {
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();

// Session ID regeneration -every 25 minutes
if (!isset($_SESSION['created_at'])) {
    $_SESSION['created_at'] = time();
} elseif (time() - $_SESSION['created_at'] > 1500) {
    session_regenerate_id(true);
    $_SESSION['created_at'] = time();
}

// ---------------------------------------------------------------------------
// Core Services
// ---------------------------------------------------------------------------

$db = Database::getInstance($config['database']['path']);
$auth = new Auth($db);
$pageModel = new Page($db);
$settingModel = new Setting($db);
$vision = new Engine();

Flight::set('config', $config);
Flight::set('db', $db);
Flight::set('auth', $auth);
Flight::set('pageModel', $pageModel);
Flight::set('settingModel', $settingModel);
Flight::set('vision', $vision);

// ---------------------------------------------------------------------------
// Flash Messages
// ---------------------------------------------------------------------------

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
Flight::set('flash', $flash);

// ---------------------------------------------------------------------------
// Vision Custom Tags
// ---------------------------------------------------------------------------

$vision->tags()->register('css', function (string $file) {
    return '<link rel="stylesheet" href="/assets/css/' . ltrim($file, '/') . '">';
});

$vision->tags()->register('js', function (string $file) {
    return '<script src="/assets/js/' . ltrim($file, '/') . '"></script>';
});

$vision->tags()->register('img', function (string $file, string $alt = '', string $class = '') {
    $attrs = 'src="/assets/img/' . ltrim($file, '/') . '"';
    $attrs .= ' alt="' . htmlspecialchars($alt, ENT_QUOTES) . '"';
    if ($class !== '') {
        $attrs .= ' class="' . htmlspecialchars($class, ENT_QUOTES) . '"';
    }
    return '<img ' . $attrs . '>';
});

$vision->tags()->register('site_url', function (string $path = '') {
    return '/' . ltrim($path, '/');
});

$vision->tags()->register('current_year', fn () => date('Y'));

$vision->tags()->register('csrf', function () {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
});

// ---------------------------------------------------------------------------
// Plugins
// ---------------------------------------------------------------------------

PluginLoader::loadAll($config['plugins']['path'], $vision);

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

Flight::map('vision', function (string $template, array $data = [], ?string $basePath = null) {
    $vision = Flight::get('vision');
    $settings = Flight::get('settingModel')->all();
    $data = array_merge([
        'flash' => Flight::get('flash'),
    ], $settings, $data);
    echo $vision->render($template, $data, $basePath);
});

Flight::map('validateCsrf', function () {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        Flight::halt(403, 'Invalid CSRF token');
    }
});

// ---------------------------------------------------------------------------
// Routes -Auth (unprotected)
// ---------------------------------------------------------------------------

Flight::route('GET /admin/login', function () {
    (new AuthController())->showLogin();
});

Flight::route('POST /admin/login', function () {
    (new AuthController())->login();
});

Flight::route('POST /admin/logout', function () {
    Flight::validateCsrf();
    (new AuthController())->logout();
});

// ---------------------------------------------------------------------------
// Routes -Admin (protected)
// ---------------------------------------------------------------------------

Flight::group('/admin', function () {

    Flight::route('GET /', function () {
        (new AdminController())->dashboard();
    });

    Flight::route('GET /pages', function () {
        (new AdminController())->pages();
    });

    Flight::route('GET /pages/create', function () {
        (new AdminController())->createPage();
    });

    Flight::route('POST /pages/store', function () {
        (new AdminController())->storePage();
    });

    Flight::route('GET /pages/@id:[0-9]+/edit', function (string $id) {
        (new AdminController())->editPage((int) $id);
    });

    Flight::route('POST /pages/@id:[0-9]+/update', function (string $id) {
        (new AdminController())->updatePage((int) $id);
    });

    Flight::route('POST /pages/@id:[0-9]+/delete', function (string $id) {
        (new AdminController())->deletePage((int) $id);
    });

    Flight::route('GET /settings', function () {
        (new AdminController())->settings();
    });

    Flight::route('POST /settings', function () {
        (new AdminController())->saveSettings();
    });

}, [new AuthMiddleware()]);

// ---------------------------------------------------------------------------
// Routes -Public Pages
// ---------------------------------------------------------------------------

Flight::route('GET /', function () {
    (new PageController())->show('home');
});

Flight::route('GET *', function () {
    $slug = trim(Flight::request()->url, '/');
    (new PageController())->show($slug);
});

// ---------------------------------------------------------------------------
// Start
// ---------------------------------------------------------------------------

Flight::start();
