<?php
require_once "function.php";
start_secure_session();
request_log();

if (!empty($_SESSION['force_password_change'])) {
    header("location:ganti_password.php");
    exit;
}

if (!empty($_SESSION['screen_locked'])) {
    header("location:lock.php");
    exit;
}

if (!empty($_SESSION['admin']) || !empty($_SESSION['petugas'])) {
    header("location:index.php");
    exit;
}

$koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);
if ($koneksi->connect_error) {
    die("Koneksi database gagal. Pastikan MySQL di XAMPP sudah berjalan.");
}

$koneksi->query("
    CREATE TABLE IF NOT EXISTS tb_login_attempt (
        attempt_key varchar(64) NOT NULL,
        account_id int(11) NULL,
        username varchar(100) NOT NULL,
        ip_address varchar(45) NOT NULL,
        failed_attempt int(11) NOT NULL DEFAULT 0,
        lock_until datetime NULL,
        last_attempt datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (attempt_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$koneksi->query("
    CREATE TABLE IF NOT EXISTS tb_audit_log (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        user_id int(11) NULL,
        user_level varchar(20) NOT NULL DEFAULT 'guest',
        action varchar(50) NOT NULL,
        description text NULL,
        ip_address varchar(45) NOT NULL,
        user_agent varchar(255) NOT NULL DEFAULT '',
        url varchar(255) NOT NULL DEFAULT '',
        referrer varchar(255) NOT NULL DEFAULT '',
        status varchar(20) NOT NULL DEFAULT 'SUCCESS',
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_audit_user (user_id),
        KEY idx_audit_action (action),
        KEY idx_audit_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$max_attempt = 3;
$lock_duration = 30; // detik
$error = "";
$username_input = "";
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$referrer = $_SERVER['HTTP_REFERER'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === "") {
    $username_input = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $koneksi->prepare("SELECT id, password, level, status FROM tb_pengguna WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username_input, $username_input);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    $account_id = $data['id'] ?? null;
    $attempt_identity = $account_id ? (string) $account_id : strtolower($username_input);
    $attempt_key = hash('sha256', $attempt_identity . '|' . $ip_address);

    $attempt_stmt = $koneksi->prepare("SELECT failed_attempt, lock_until FROM tb_login_attempt WHERE attempt_key=?");
    $attempt_stmt->bind_param("s", $attempt_key);
    $attempt_stmt->execute();
    $attempt = $attempt_stmt->get_result()->fetch_assoc();

    if ($attempt && $attempt['lock_until']) {
        $lock_until = strtotime($attempt['lock_until']);
        if ($lock_until > time()) {
            $sisa_waktu = $lock_until - time();
            $error = "Terlalu banyak percobaan. Coba lagi dalam $sisa_waktu detik.";
        } else {
            $attempt['failed_attempt'] = 0;
            $attempt['lock_until'] = null;
        }
    }

    if ($error === "" && $data && ($data['status'] ?? 'aktif') !== 'aktif') {
        $error = "Akun tidak aktif. Hubungi administrator.";
        audit_log('ACCOUNT_REVOKED', 'Percobaan login akun nonaktif: ' . $username_input, 'DENIED');
    }

    if ($error === "" && $data && password_verify($password, $data['password'])) {
        session_regenerate_id(true);

        if ($data['level'] === 'petugas') {
            $work_hour = (int) date('G');
            if ($work_hour < 6 || $work_hour >= 23) {
                unset($_SESSION['petugas']);
                audit_log('WORK_HOURS_VIOLATION', 'Login petugas di luar jam 06:00-23:00', 'DENIED');
                $error = "Akses petugas hanya tersedia pukul 06:00-23:00.";
            }
        }

        if ($error === "") {
            $_SESSION[$data['level'] === 'admin' ? 'admin' : 'petugas'] = $data['id'];
        $log_stmt = $koneksi->prepare("
            INSERT INTO tb_audit_log
                (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
            VALUES (?, ?, 'LOGIN', 'Login berhasil', ?, ?, ?, ?, 'SUCCESS')
        ");
        $log_stmt->bind_param(
            "isssss",
            $data['id'],
            $data['level'],
            $ip_address,
            $user_agent,
            $request_uri,
            $referrer
        );
        $log_stmt->execute();

        $delete_attempt = $koneksi->prepare("DELETE FROM tb_login_attempt WHERE attempt_key=?");
        $delete_attempt->bind_param("s", $attempt_key);
        $delete_attempt->execute();

        $password_default = $data['level'] === 'admin' ? 'admin123' : 'petugas123';
        if (password_verify($password_default, $data['password']) && $password === $password_default) {
            $_SESSION['force_password_change'] = $data['id'];
            header("location:ganti_password.php");
            exit;
        }

        header("location:index.php");
        exit;
    }
    }

    if ($error === "") {
        // Pesan sama untuk akun tak dikenal & password salah, agar username tidak bisa ditebak
        $failed_attempt = (int) ($attempt['failed_attempt'] ?? 0) + 1;
        $lock_until = null;
        if ($failed_attempt >= $max_attempt) {
            $lock_until = date('Y-m-d H:i:s', time() + $lock_duration);
            $error = "Terlalu banyak percobaan. Login dikunci $lock_duration detik.";
        } else {
            $sisa = $max_attempt - $failed_attempt;
            $error = "Username atau password salah. Sisa percobaan: $sisa.";
        }

        $failed_username = strtolower($username_input);
        $log_stmt = $koneksi->prepare("
            INSERT INTO tb_audit_log
                (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
            VALUES (NULL, 'guest', 'LOGIN_FAILED', ?, ?, ?, ?, ?, 'DENIED')
        ");
        $log_stmt->bind_param(
            "sssss",
            $failed_username,
            $ip_address,
            $user_agent,
            $request_uri,
            $referrer
        );
        $log_stmt->execute();

        $save_attempt = $koneksi->prepare("
            INSERT INTO tb_login_attempt
                (attempt_key, account_id, username, ip_address, failed_attempt, lock_until, last_attempt)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE
                account_id=VALUES(account_id),
                username=VALUES(username),
                ip_address=VALUES(ip_address),
                failed_attempt=VALUES(failed_attempt),
                lock_until=VALUES(lock_until),
                last_attempt=NOW()
        ");
        $save_attempt->bind_param(
            "sissis",
            $attempt_key,
            $account_id,
            $username_input,
            $ip_address,
            $failed_attempt,
            $lock_until
        );
        $save_attempt->execute();
    }
}

$jumlah_buku = (int) $koneksi->query("SELECT COUNT(*) FROM tb_buku")->fetch_row()[0];
$jumlah_anggota = (int) $koneksi->query("SELECT COUNT(*) FROM tb_anggota")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · E-Pustaka</title>
    <link rel="icon" href="img/favicon.png">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="dist/css/epustaka.css">
</head>
<body class="login-page-ep">

<main class="login-shell">
    <section class="login-art" aria-hidden="true">
        <div class="brand"><i class="fa fa-bookmark"></i> E<em>-</em>Pustaka</div>
        <blockquote>
            “Buku adalah jendela dunia,<br>dan perpustakaan adalah <em>pintunya</em>.”
        </blockquote>
        <div class="shelf">
            <?php foreach ([['#c8553d', 78], ['#2f6f5e', 92], ['#e0b04f', 64], ['#1f2a2e', 86], ['#8a5a44', 72], ['#4f7a9a', 96], ['#c8553d', 58], ['#2f6f5e', 82], ['#e0b04f', 70]] as [$warna, $tinggi]): ?>
                <span style="background:<?= $warna ?>;height:<?= $tinggi ?>%"></span>
            <?php endforeach; ?>
        </div>
        <div class="login-stats">
            <div><strong><?= $jumlah_buku ?></strong><span>judul buku</span></div>
            <div><strong><?= $jumlah_anggota ?></strong><span>anggota</span></div>
        </div>
        <p class="school">SMP At Tin · Universitas Muhammadiyah Purwokerto</p>
    </section>

    <section class="login-form">
        <form method="post" autocomplete="on">
            <span class="eyebrow">Ruang Petugas</span>
            <h1>Selamat datang kembali</h1>
            <p class="muted">Masuk untuk mengelola koleksi dan sirkulasi perpustakaan.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-ep" role="alert"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <label for="username">Username atau email</label>
            <div class="field">
                <i class="fa fa-user-o"></i>
                <input id="username" type="text" name="username" value="<?= htmlspecialchars($username_input) ?>" placeholder="mis. admin" required autofocus>
            </div>

            <label for="password">Password</label>
            <div class="field">
                <i class="fa fa-lock"></i>
                <input id="password" type="password" name="password" placeholder="••••••••" required>
                <button type="button" class="toggle-pass" aria-label="Tampilkan password"
                        onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.firstChild.className='fa '+(p.type==='password'?'fa-eye':'fa-eye-slash')"><i class="fa fa-eye"></i></button>
            </div>

            <button type="submit" class="btn-ep">Masuk <i class="fa fa-arrow-right"></i></button>
            <p class="hint">Hak akses (admin/petugas) dikenali otomatis dari akun Anda.</p>
        </form>
    </section>
</main>

</body>
</html>
