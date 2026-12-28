<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

const DB_HOST = '127.0.0.1';
const DB_NAME = 'tms_db';
const DB_USER = 'root';
const DB_PASS = ''; 

try {
    $pdo = new PDO(
        'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Không kết nối được CSDL. Hãy import database.sql và kiểm tra config.php. Chi tiết: '.htmlspecialchars($e->getMessage()));
}
function e($value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8'); }
function go(string $url): never { header('Location: '.$url); exit; }
function flash(string $message, string $type='ok'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f=$_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="notice '.($f['type']==='error'?'error':'').'">'.e($f['message']).'</div>';
    }
}
function nav(string $active, string $title): void { ?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> | TMS</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="app">
<aside class="sidebar"><a class="brand" href="index.php"><span class="brand-mark">T</span><span>TMS<small>TIME MANAGEMENT</small></span></a><div class="nav-label">MENU CHÍNH</div><nav class="nav">
<a class="<?=$active==='home'?'active':''?>" href="index.php">⌂ &nbsp; Trang chủ</a><a class="<?=$active==='tasks'?'active':''?>" href="tasks.php">▤ &nbsp; Công việc</a><a class="<?=$active==='schedule'?'active':''?>" href="schedule.php">▦ &nbsp; Lịch trình</a><a class="<?=$active==='stats'?'active':''?>" href="statistics.php">◔ &nbsp; Thống kê</a></nav><div class="side-bottom">✦ &nbsp; Lập kế hoạch tốt hơn<br><b>Quản lý thời gian hiệu quả.</b></div></aside>
<main class="main"><div class="topbar"><span class="crumb">TMS / <?=e($title)?></span><div class="user"><span class="avatar">U</span> Người dùng</div></div><?php show_flash(); ?>
<?php }
function end_page(): void { echo '</main></div></body></html>'; }
