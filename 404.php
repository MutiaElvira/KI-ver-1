<?php
http_response_code(404);
$redirect_url = $redirect_url ?? 'index.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="5;url=<?= htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') ?>">
    <title>Halaman Tidak Ditemukan</title>
</head>
<body>
    <main>
        <h1>Error 404 - Halaman Tidak Ditemukan</h1>
        <p>Halaman yang Anda cari tidak tersedia.</p>
        <p>Anda akan dialihkan dalam 5 detik.</p>
        <a href="<?= htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') ?>">Kembali ke Dashboard</a>
    </main>
</body>
</html>
