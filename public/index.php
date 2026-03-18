<?php
// public/index.php
define('ROOT', dirname(__DIR__));

require ROOT . '/vendor/autoload.php';

use flight\Engine;

$app = new Engine();

// ── Config ──────────────────────────────────────────────
$cfg    = require ROOT . '/config/app.php';
$dbCfg  = require ROOT . '/config/database.php';

date_default_timezone_set($cfg['timezone']);

// ── PDO ─────────────────────────────────────────────────
try {
    $pdo = new PDO(
        "mysql:host={$dbCfg['host']};dbname={$dbCfg['dbname']};charset={$dbCfg['charset']}",
        $dbCfg['username'],
        $dbCfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ]
    );
} catch (PDOException $e) {
    die('DB Error: ' . $e->getMessage());
}

$app->register('db', PDO::class, [], fn() => $pdo);

// ── Helpers globales ─────────────────────────────────────
function base_url(string $path = ''): string {
    $cfg = require ROOT . '/config/app.php';
    return rtrim($cfg['url'], '/') . '/' . ltrim($path, '/');
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function session_flash(string $key, $val = null) {
    if (!isset($_SESSION)) session_start();
    if ($val !== null) { $_SESSION['flash'][$key] = $val; return; }
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}

function auth(): ?object {
    if (!isset($_SESSION)) session_start();
    return $_SESSION['user'] ?? null;
}

function require_auth(): void {
    if (!auth()) {
        header('Location: ' . base_url('admin/login'));
        exit;
    }
}

function slugify(string $text): string {
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[áàäâã]/u', 'a', $text);
    $text = preg_replace('/[éèëê]/u',  'e', $text);
    $text = preg_replace('/[íìïî]/u',  'i', $text);
    $text = preg_replace('/[óòöôõ]/u', 'o', $text);
    $text = preg_replace('/[úùüû]/u',  'u', $text);
    $text = preg_replace('/[ñ]/u',     'n', $text);
    $text = preg_replace('/[^a-z0-9\s-]/u', '', $text);
    $text = preg_replace('/[\s-]+/', '-', trim($text));
    return $text;
}

session_start();

// ── Registrar controladores ─────────────────────────────
require ROOT . '/app/controllers/FrontController.php';
require ROOT . '/app/controllers/AdminController.php';

// ── Rutas Front ──────────────────────────────────────────
$app->route('GET /', function() use ($app, $pdo, $cfg) {
    FrontController::home($app, $pdo, $cfg);
});

$app->route('GET /categoria/@slug', function($slug) use ($app, $pdo, $cfg) {
    FrontController::category($app, $pdo, $cfg, $slug);
});

$app->route('GET /post/@slug', function($slug) use ($app, $pdo, $cfg) {
    FrontController::post($app, $pdo, $cfg, $slug);
});

$app->route('POST /post/@slug/comment', function($slug) use ($app, $pdo, $cfg) {
    FrontController::addComment($app, $pdo, $cfg, $slug);
});

// ── Rutas Admin ──────────────────────────────────────────
$app->route('GET /admin/login',  function() use ($app, $pdo) { AdminController::loginForm($app); });
$app->route('POST /admin/login', function() use ($app, $pdo) { AdminController::login($app, $pdo); });
$app->route('GET /admin/logout', function() use ($app) { AdminController::logout($app); });

$app->route('GET /admin',                  function() use ($app, $pdo) { AdminController::dashboard($app, $pdo); });
$app->route('GET /admin/posts',            function() use ($app, $pdo) { AdminController::posts($app, $pdo); });
$app->route('GET /admin/posts/create',     function() use ($app, $pdo) { AdminController::postCreate($app, $pdo); });
$app->route('POST /admin/posts/store',     function() use ($app, $pdo) { AdminController::postStore($app, $pdo); });
$app->route('GET /admin/posts/@id/edit',   function($id) use ($app, $pdo) { AdminController::postEdit($app, $pdo, $id); });
$app->route('POST /admin/posts/@id/update',function($id) use ($app, $pdo) { AdminController::postUpdate($app, $pdo, $id); });
$app->route('POST /admin/posts/@id/delete',function($id) use ($app, $pdo) { AdminController::postDelete($app, $pdo, $id); });

$app->route('GET /admin/categories',             function() use ($app, $pdo) { AdminController::categories($app, $pdo); });
$app->route('GET /admin/categories/create',      function() use ($app, $pdo) { AdminController::categoryCreate($app, $pdo); });
$app->route('POST /admin/categories/store',      function() use ($app, $pdo) { AdminController::categoryStore($app, $pdo); });
$app->route('GET /admin/categories/@id/edit',    function($id) use ($app, $pdo) { AdminController::categoryEdit($app, $pdo, $id); });
$app->route('POST /admin/categories/@id/update', function($id) use ($app, $pdo) { AdminController::categoryUpdate($app, $pdo, $id); });
$app->route('POST /admin/categories/@id/delete', function($id) use ($app, $pdo) { AdminController::categoryDelete($app, $pdo, $id); });

$app->route('GET /admin/comments',             function() use ($app, $pdo) { AdminController::comments($app, $pdo); });
$app->route('POST /admin/comments/@id/approve',function($id) use ($app, $pdo) { AdminController::commentApprove($app, $pdo, $id); });
$app->route('POST /admin/comments/@id/delete', function($id) use ($app, $pdo) { AdminController::commentDelete($app, $pdo, $id); });

$app->route('GET /admin/media',        function() use ($app, $pdo) { AdminController::media($app, $pdo); });
$app->route('POST /admin/media/upload',function() use ($app, $pdo) { AdminController::mediaUpload($app, $pdo); });
$app->route('POST /admin/media/@id/delete', function($id) use ($app, $pdo) { AdminController::mediaDelete($app, $pdo, $id); });

$app->route('GET /admin/users',            function() use ($app, $pdo) { AdminController::users($app, $pdo); });
$app->route('GET /admin/users/create',     function() use ($app, $pdo) { AdminController::userCreate($app, $pdo); });
$app->route('POST /admin/users/store',     function() use ($app, $pdo) { AdminController::userStore($app, $pdo); });
$app->route('GET /admin/users/@id/edit',   function($id) use ($app, $pdo) { AdminController::userEdit($app, $pdo, $id); });
$app->route('POST /admin/users/@id/update',function($id) use ($app, $pdo) { AdminController::userUpdate($app, $pdo, $id); });
$app->route('POST /admin/users/@id/delete',function($id) use ($app, $pdo) { AdminController::userDelete($app, $pdo, $id); });

// ── Start ────────────────────────────────────────────────
$app->start();
