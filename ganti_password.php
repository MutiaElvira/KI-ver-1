<?php
require_once "function.php";
start_secure_session();
request_log();

$koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);
if ($koneksi->connect_error) {
    die("Koneksi database gagal.");
}

$user_id = $_SESSION['force_password_change'] ?? null;
if (!$user_id) {
    header("location:login.php");
    exit;
}

$pesan = "";
$tipe_pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ganti_password'])) {
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    $huruf_besar = preg_match('/[A-Z]/', $password_baru);
    $angka = preg_match('/[0-9]/', $password_baru);
    $simbol = preg_match('/[^a-zA-Z0-9]/', $password_baru);

    if (strlen($password_baru) < 8 || !$huruf_besar || !$angka || !$simbol) {
        $pesan = "Password minimal 8 karakter dan harus mengandung huruf besar, angka, serta simbol.";
        $tipe_pesan = "error";
    } elseif ($password_baru !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $tipe_pesan = "error";
    } else {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("UPDATE tb_pengguna SET password=? WHERE id=?");
        $stmt->bind_param("si", $password_hash, $user_id);

        if ($stmt->execute()) {
            unset($_SESSION['force_password_change']);
            header("location:index.php");
            exit;
        }

        $pesan = "Password gagal diperbarui.";
        $tipe_pesan = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password</title>
</head>
<body>
    <h1>Ganti Password Awal</h1>
    <p>Anda wajib mengganti password default sebelum dapat membuka dashboard.</p>

    <?php if ($pesan): ?>
        <p><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="password_baru">Password baru</label>
        <input id="password_baru" type="password" name="password_baru" required>

        <label for="konfirmasi_password">Konfirmasi password</label>
        <input id="konfirmasi_password" type="password" name="konfirmasi_password" required>

        <button type="submit" name="ganti_password">Ganti Password</button>
    </form>
</body>
</html>
