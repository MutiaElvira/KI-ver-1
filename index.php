<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING | E_DEPRECATED));
require_once "function.php";
start_secure_session();
request_log();

if (!empty($_SESSION['petugas']) && empty($_SESSION['admin'])) {
	$work_hour = (int) date('G');
	if ($work_hour < 6 || $work_hour >= 23) {
		http_response_code(403);
		audit_log('WORK_HOURS_VIOLATION', 'Akses petugas di luar jam 06:00-23:00', 'DENIED');
		$redirect_url = 'login.php';
		include '403.php';
		exit;
	}
}

if (!empty($_SESSION['force_password_change'])) {
	header("location:ganti_password.php");
	exit;
}

$user_id = $_SESSION['admin'] ?? $_SESSION['petugas'] ?? null;
if (!$user_id) {
	header("location:login.php");
	exit; // tanpa exit, halaman admin tetap terkirim ke browser
}
$is_admin = !empty($_SESSION['admin']);

$idle_timeout = 900;
if (!isset($_SESSION['last_activity'])) {
	$_SESSION['last_activity'] = time();
} elseif (time() - $_SESSION['last_activity'] > $idle_timeout) {
	$_SESSION['screen_locked'] = true;
	$_SESSION['lock_reason'] = 'idle';
	header("location:lock.php");
	exit;
}
$_SESSION['last_activity'] = time();

if (!empty($_SESSION['screen_locked'])) {
	header("location:lock.php");
	exit;
}

$koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);
$koneksi->set_charset("utf8mb4");

$active_stmt = $koneksi->prepare("SELECT status FROM tb_pengguna WHERE id=?");
$active_stmt->bind_param("i", $user_id);
$active_stmt->execute();
$active_user = $active_stmt->get_result()->fetch_assoc();
if (!$active_user || ($active_user['status'] ?? 'aktif') !== 'aktif') {
	audit_log('ACCOUNT_REVOKED', 'Sesi dihentikan karena akun nonaktif', 'DENIED');
	session_destroy();
	header("location:login.php");
	exit;
}

// shortcut: escape semua input GET/POST sekali di sini karena halaman lama menyusun SQL dengan string.
// Halaman yang pakai prepared statement membaca $raw_post. Upgrade: ganti tiap query ke prepared statement.
$raw_post = $_POST;
foreach (['_GET', '_POST'] as $src) {
	foreach ($$src as $k => $v) {
		if (is_string($v) && $k !== 'password') $GLOBALS[$src][$k] = $koneksi->real_escape_string($v);
	}
}

$stmt = $koneksi->prepare("SELECT * FROM tb_pengguna WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) { session_destroy(); header("location:login.php"); exit; }

// page => [judul, ikon, [aksi => file], khusus admin]
$routes = [
	'home'                     => ['Dashboard', 'fa-compass', ['' => 'home.php'], false],
	'buku'                     => ['Koleksi Buku', 'fa-book', ['' => 'page/buku/buku.php', 'tambah' => 'page/buku/tambah.php', 'ubah' => 'page/buku/ubah.php', 'hapus' => 'page/buku/hapus.php'], false],
	'anggota'                  => ['Anggota', 'fa-users', ['' => 'page/anggota/anggota.php', 'tambahanggota' => 'page/anggota/tambahanggota.php', 'ubahanggota' => 'page/anggota/ubahanggota.php', 'hapusanggota' => 'page/anggota/hapusanggota.php'], false],
	'lokasibuku'               => ['Lokasi Rak', 'fa-map-signs', ['' => 'page/lokasibuku/rak.php', 'tambahrak' => 'page/lokasibuku/tambahrak.php'], false],
	'denda'                    => ['Tarif Denda', 'fa-money', ['' => 'page/denda/denda.php', 'ubah' => 'page/denda/ubah.php'], false],
	'transaksi'                => ['Peminjaman', 'fa-exchange', ['' => 'page/transaksi/transaksi.php', 'tambahtransaksi' => 'page/transaksi/tambahtransaksi.php', 'kembali' => 'page/transaksi/kembali.php', 'perpanjang' => 'page/transaksi/perpanjang.php', 'hilang' => 'page/transaksi/kembalibukuhilang.php'], false],
	'transaksi_kembali'        => ['Pengembalian', 'fa-undo', ['' => 'page/transaksi/kembalibuku.php'], false],
	'transaksi_hilang'         => ['Buku Hilang', 'fa-question-circle', ['' => 'page/transaksi/bukuhilang.php', 'gantirugi' => 'page/transaksi/gantirugi.php'], false],
	'transaksi_gantirugi'      => ['Ganti Rugi', 'fa-handshake-o', ['' => 'page/transaksi/gantirugibuku.php'], false],
	'pengguna'                 => ['Pengguna', 'fa-id-badge', ['' => 'page/pengguna/pengguna2.php', 'tambahpengguna' => 'page/pengguna/tambahpengguna2.php', 'ubahpengguna' => 'page/pengguna/ubahpengguna.php', 'hapuspengguna' => 'page/pengguna/hapuspengguna.php'], true],
	'laporan_buku'             => ['Laporan Buku', 'fa-file-text-o', ['' => 'page/laporan/laporan_buku.php'], true],
	'laporan_anggota'          => ['Laporan Anggota', 'fa-file-text-o', ['' => 'page/laporan/laporan_anggota.php'], true],
	'laporan_transaksi'        => ['Laporan Peminjaman', 'fa-file-text-o', ['' => 'page/laporan/laporan_transaksi.php'], true],
	'laporan_transaksikembali' => ['Laporan Pengembalian', 'fa-file-text-o', ['' => 'page/laporan/laporan_transaksikembali.php'], true],
	'laporan_bukuhilang'       => ['Laporan Buku Hilang', 'fa-file-text-o', ['' => 'page/laporan/laporan_bukuhilang.php'], true],
	'laporan_gantirugibuku'    => ['Laporan Ganti Rugi', 'fa-file-text-o', ['' => 'page/laporan/laporan_gantirugibuku.php'], true],
];

$page = $_GET['page'] ?? '';
$aksi = $_GET['aksi'] ?? '';
if ($page === '') $page = 'home';
$route = $routes[$page] ?? null;
$file = $route[2][$aksi] ?? null;
$forbidden = $route && $route[3] && !$is_admin;
$not_found = !$route || (!$forbidden && $file === null);
if ($forbidden) {
	$file = null;
	http_response_code(403);
	audit_log('ACCESS_VIOLATION', 'Pelanggaran akses route admin: ' . $page, 'DENIED');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $route) {
	$crud_action = 'UPDATE';
	if (in_array($aksi, ['hapus', 'hapusanggota', 'hapuspengguna'], true)) $crud_action = 'DELETE';
	elseif (in_array($aksi, ['tambah', 'tambahanggota', 'tambahrak', 'tambahpengguna', 'tambahtransaksi'], true)) $crud_action = 'CREATE';
	audit_log($crud_action, 'Aktivitas ' . $crud_action . ' pada modul ' . $page, 'ATTEMPT');
}

$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggal_hari_ini = $hari[date('w')] . ', ' . date('j') . ' ' . $bulan[date('n')] . ' ' . date('Y');

function menu($page, $routes, $aktif) {
	[$judul, $ikon] = $routes[$page];
	$kelas = $aktif === $page ? ' class="active"' : '';
	return "<li$kelas><a href=\"?page=$page\"><i class=\"fa $ikon\"></i> <span>$judul</span></a></li>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= e($route[0] ?? 'Halaman tidak ditemukan') ?> · E-Pustaka</title>
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <link rel="icon" href="img/favicon.png">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="bower_components/morris.js/morris.css">
  <link rel="stylesheet" href="dataTables/DataTables-1.10.20/css/dataTables.bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="dist/css/epustaka.css">
</head>
<body class="hold-transition skin-epustaka sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <a href="index.php" class="logo">
      <span class="logo-mini"><i class="fa fa-bookmark"></i></span>
      <span class="logo-lg"><i class="fa fa-bookmark"></i> E<em>-</em>Pustaka</span>
    </a>
    <nav class="navbar navbar-static-top">
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"><span class="sr-only">Buka/tutup menu</span></a>
      <div class="navbar-title hidden-xs">
        <i class="fa <?= e($route[1] ?? 'fa-question') ?>"></i> <?= e($route[0] ?? 'Tidak ditemukan') ?>
      </div>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li class="navbar-date hidden-xs hidden-sm"><span><i class="fa fa-calendar-o"></i> <?= $tanggal_hari_ini ?></span></li>
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <span class="avatar avatar-sm"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></span>
              <span class="hidden-xs"><?= e($user['nama']) ?></span> <i class="fa fa-angle-down"></i>
            </a>
            <ul class="dropdown-menu">
              <li class="user-header-lite">
                <strong><?= e($user['nama']) ?></strong>
                <small>@<?= e($user['username']) ?> · <?= e(ucfirst($user['level'])) ?></small>
              </li>
              <li><a href="lock.php?action=lock"><i class="fa fa-lock"></i> Kunci Layar</a></li>
              <li><a href="logout.php" onclick="return confirm('Keluar dari E-Pustaka?')"><i class="fa fa-sign-out"></i> Keluar</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <aside class="main-sidebar">
    <section class="sidebar">
      <div class="user-panel">
        <?php if ($user['foto'] && is_file('img/' . $user['foto'])): ?>
          <img src="img/<?= e(rawurlencode($user['foto'])) ?>" class="avatar avatar-lg" alt="">
        <?php else: ?>
          <span class="avatar avatar-lg"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></span>
        <?php endif; ?>
        <div class="info">
          <p><?= e($user['nama']) ?></p>
          <span class="role-badge"><?= $is_admin ? 'Administrator' : 'Petugas' ?></span>
        </div>
      </div>

      <ul class="sidebar-menu" data-widget="tree">
        <?= menu('home', $routes, $page) ?>

        <li class="header">Katalog</li>
        <?= menu('buku', $routes, $page) ?>
        <?= menu('anggota', $routes, $page) ?>
        <?= menu('lokasibuku', $routes, $page) ?>
        <?= menu('denda', $routes, $page) ?>

        <li class="header">Sirkulasi</li>
        <?= menu('transaksi', $routes, $page) ?>
        <?= menu('transaksi_kembali', $routes, $page) ?>
        <?= menu('transaksi_hilang', $routes, $page) ?>
        <?= menu('transaksi_gantirugi', $routes, $page) ?>

        <?php if ($is_admin): ?>
        <li class="header">Administrasi</li>
        <?= menu('pengguna', $routes, $page) ?>
        <li class="treeview<?= strpos($page, 'laporan_') === 0 ? ' active menu-open' : '' ?>">
          <a href="?page=laporan_buku"><i class="fa fa-bar-chart"></i> <span>Laporan</span>
            <span class="pull-right-container"><i class="fa fa-angle-right pull-right"></i></span>
          </a>
          <ul class="treeview-menu">
            <?php foreach (['laporan_buku', 'laporan_anggota', 'laporan_transaksi', 'laporan_transaksikembali', 'laporan_bukuhilang', 'laporan_gantirugibuku'] as $p): ?>
              <li<?= $page === $p ? ' class="active"' : '' ?>><a href="?page=<?= $p ?>"><i class="fa fa-angle-right"></i> <?= e(substr($routes[$p][0], 8)) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <?php endif; ?>
      </ul>
    </section>
  </aside>

  <div class="content-wrapper">
    <section class="content">
      <?php if ($file): ?>
        <?php include $file; ?>
      <?php elseif ($forbidden): ?>
        <?php $redirect_url = 'index.php'; include '403.php'; ?>
      <?php elseif ($not_found): ?>
        <?php
          http_response_code(404);
          audit_log('NOT_FOUND', 'Route tidak ditemukan: ' . $page, 'DENIED');
          $redirect_url = 'index.php';
          include '404.php';
        ?>
      <?php else: ?>
        <div class="empty-state">
          <i class="fa fa-book"></i>
          <h2>Halaman tidak ditemukan</h2>
          <p>Halaman yang Anda cari tidak ada atau Anda tidak punya akses.</p>
          <a href="index.php" class="btn btn-primary">Kembali ke Dashboard</a>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">E-Pustaka · Sistem Informasi Perpustakaan</div>
    <span>&copy; <?= date('Y') ?> SMP At Tin Universitas Muhammadiyah Purwokerto</span>
  </footer>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/raphael/raphael.min.js"></script>
<script src="bower_components/morris.js/morris.min.js"></script>
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dataTables/DataTables-1.10.20/js/jquery.dataTables.min.js"></script>
<script src="dataTables/DataTables-1.10.20/js/dataTables.bootstrap.min.js"></script>
<script>
$.extend(true, $.fn.dataTable.defaults, {
  ordering: false,
  autoWidth: false,
  language: {
    search: '', searchPlaceholder: 'Cari…', lengthMenu: 'Tampilkan _MENU_',
    info: '_START_–_END_ dari _TOTAL_ data', infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_)',
    zeroRecords: 'Tidak ada data yang cocok', emptyTable: 'Belum ada data',
    paginate: { previous: '‹', next: '›' }
  }
});
$(function () {
  $('#datatables, #anggota, #pengguna, #transaksi').DataTable();

  // Form "Tampilkan" di halaman laporan: muat tabel hasil filter tanpa pindah halaman
  var laporan = {
    Myform: ['export_laporan_transaksi_excel.php', '.tampung'],
    Myform1: ['export_laporan_buku_excel.php', '.tampung1'],
    Myform2: ['export_laporan_transaksikembali_excel.php', '.tampung2'],
    Myform3: ['export_laporan_bukuhilang_excel.php', '.tampung3'],
    Myform4: ['export_laporan_gantirugi_excel.php', '.tampung4']
  };
  $.each(laporan, function (id, cfg) {
    $('#' + id).on('submit', function (ev) {
      ev.preventDefault();
      $.post('page/laporan/' + cfg[0], $(this).serialize(), function (html) {
        $(cfg[1]).html(html).find('.table').DataTable();
      });
    });
  });
});
</script>
</body>
</html>
