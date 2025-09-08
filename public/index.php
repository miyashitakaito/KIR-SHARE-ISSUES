<?php
require_once __DIR__ . '/../config/Env.php';
require_once __DIR__ . '/../app/Http/Controllers/AuthController.php';

$path = $_GET['page'] ?? 'home';
$auth = new AuthController();

switch ($path) {
    case 'register':
        $auth->registerForm();
        break;
    case 'register_submit':
        $auth->registerSubmit();
        break;
    default:
        echo "<h1>トップページ</h1>";
        break;
}