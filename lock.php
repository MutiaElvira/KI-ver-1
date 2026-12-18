<?php
require_once "function.php";
start_secure_session();
request_log();

$koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);
if ($koneksi->connect_error) {
    die("Koneksi database gagal.");
}

$user_id = $_SESSION['admin'] ?? $_SESSION['petugas'] ?? null;
if (!$user_id) {
    header("location:login.php");
    exit;
}

if (($_GET['action'] ?? '') === 'lock') {
    $_SESSION['screen_locked'] = true;
    $_SESSION['lock_reason'] = 'manual';
}

if (empty($_SESSION['screen_locked'])) {
    header("location:index.php");
    exit;
}

$stmt = $koneksi->prepare("SELECT id, username, nama, password FROM tb_pengguna WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $password = $_POST['password'] ?? '';
    if ($user && password_verify($password, $user['password'])) {
        unset($_SESSION['screen_locked']);
        unset($_SESSION['lock_reason']);
        $_SESSION['last_activity'] = time();
        session_regenerate_id(true);
        audit_log('SCREEN_UNLOCK', 'Layar dibuka kembali', 'SUCCESS');
        header("location:index.php");
        exit;
    }

    $error = "Password salah.";
    audit_log('SCREEN_UNLOCK_FAILED', 'Percobaan membuka kunci layar gagal', 'DENIED');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layar Dikunci</title>
</head>
<body>
    <main>
        <h1>Layar Dikunci</h1>
        <p><?= !empty($_SESSION['lock_reason']) && $_SESSION['lock_reason'] === 'idle' ? 'Sesi dikunci karena tidak ada aktivitas.' : 'Sesi dikunci oleh pengguna.' ?></p>
        <p>Masukkan password untuk melanjutkan sebagai <?= htmlspecialchars($user['username'] ?? '-') ?>.</p>
        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autofocus>
            <button type="submit">Buka Kunci</button>
        </form>
        <a href="logout.php">Keluar</a>
    </main>
</body>
</html>
