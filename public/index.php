<?php
// public/index.php
// 1. Khởi tạo Session hệ thống
session_start();
if (isset($_SESSION['user'])) {
    require_once __DIR__.'/../config/DataBase.php';
    require_once __DIR__.'/../app/models/UserModel.php';
    $current=(new UserModel(new DataBase()))->find($_SESSION['user']['username']);
    if (!$current) { unset($_SESSION['user']); }
    else { $_SESSION['user']=$current; }
}
// 2. Nạp Lớp Router
require_once __DIR__ . '/../routes/Router.php';
// 3. Khởi tạo và thực thi Router
$router = new Router();
$router->dispatch();
?>