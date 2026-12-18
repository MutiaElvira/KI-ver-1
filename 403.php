<?php
http_response_code(403);
$redirect_url = $redirect_url ?? 'index.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="5;url=<?= htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') ?>">
    <title>Akses Ditolak</title>
</head>
<body>
    <main>
        <h1>Error 403 - Akses Ditolak</h1>
        <p>Anda tidak memiliki izin untuk membuka halaman ini.</p>
        <p>Anda akan dialihkan ke dashboard dalam 5 detik.</p>
        <a href="<?= htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') ?>">Kembali ke Dashboard</a>
    </main>
</body>
</html>
