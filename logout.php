<?php

require_once "function.php";
start_secure_session();

$koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);
$user_id = $_SESSION['admin'] ?? $_SESSION['petugas'] ?? null;
$user_level = !empty($_SESSION['admin']) ? 'admin' : (!empty($_SESSION['petugas']) ? 'petugas' : 'guest');
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$referrer = $_SERVER['HTTP_REFERER'] ?? '';
request_log();

$log_stmt = $koneksi->prepare("
    INSERT INTO tb_audit_log
        (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
    VALUES (?, ?, 'LOGOUT', 'Logout berhasil', ?, ?, ?, ?, 'SUCCESS')
");
$log_stmt->bind_param(
    "isssss",
    $user_id,
    $user_level,
    $ip_address,
    $user_agent,
    $request_uri,
    $referrer
);
$log_stmt->execute();

session_destroy();

header("location:login.php");

?>