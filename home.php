<?php
$q = fn($sql) => $koneksi->query($sql)->fetch_row()[0];

$judul_buku   = (int) $q("SELECT COUNT(*) FROM tb_buku");
$eksemplar    = (int) $q("SELECT COALESCE(SUM(jumlah_buku),0) FROM tb_buku");
$anggota      = (int) $q("SELECT COUNT(*) FROM tb_anggota");
$dipinjam     = (int) $q("SELECT COUNT(*) FROM tb_transaksi WHERE status='Pinjam'");
$tarif_denda  = (int) $q("SELECT denda FROM tb_denda LIMIT 1");

$terlambat = $koneksi->query("SELECT judul, nis, nama, tanggal_kembali, DATEDIFF(CURDATE(), tanggal_kembali) AS hari
	FROM tb_transaksi WHERE status='Pinjam' AND tanggal_kembali < CURDATE() ORDER BY tanggal_kembali")->fetch_all(MYSQLI_ASSOC);
$jatuh_tempo = (int) $q("SELECT COUNT(*) FROM tb_transaksi WHERE status='Pinjam' AND tanggal_kembali BETWEEN CURDATE() AND CURDATE() + INTERVAL 2 DAY");
$potensi_denda = array_sum(array_column($terlambat, 'hari')) * $tarif_denda;

$populer = $koneksi->query("SELECT judul, COUNT(*) AS total FROM tb_transaksi GROUP BY judul ORDER BY total DESC, judul LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$stok_tipis = $koneksi->query("SELECT judul, jumlah_buku, lokasi FROM tb_buku WHERE jumlah_buku <= 1 ORDER BY jumlah_buku, judul LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$status = ['Pinjam' => 0, 'Kembali' => 0, 'Hilang' => 0, 'Lunas' => 0];
foreach ($koneksi->query("SELECT status, COUNT(*) FROM tb_transaksi GROUP BY status")->fetch_all() as [$s, $n]) {
	if (isset($status[$s])) $status[$s] = (int) $n;
}

// Tren 12 bulan berakhir di bulan transaksi terakhir, supaya grafik tetap berisi walau data lama
$akhir = $q("SELECT MAX(tanggal_pinjam) FROM tb_transaksi") ?: date('Y-m-d');
$akhir = new DateTime(substr($akhir, 0, 7) . '-01');
$per_bulan = [];
foreach ($koneksi->query("SELECT DATE_FORMAT(tanggal_pinjam,'%Y-%m') AS b, COUNT(*) FROM tb_transaksi GROUP BY b")->fetch_all() as [$b, $n]) {
	$per_bulan[$b] = (int) $n;
}
$nama_bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tren = [];
for ($i = 11; $i >= 0; $i--) {
	$d = (clone $akhir)->modify("-$i month");
	$tren[] = ['bulan' => $nama_bulan[(int) $d->format('n')] . ' ' . $d->format('y'), 'pinjam' => $per_bulan[$d->format('Y-m')] ?? 0];
}

$jam = (int) date('G');
$sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
?>

<div class="hero">
	<div>
		<span class="eyebrow"><?= $tanggal_hari_ini ?></span>
		<h1><?= $sapaan ?>, <?= e(strtok($user['nama'], ' ')) ?>.</h1>
		<p>
			<?php if ($terlambat): ?>
				Ada <strong><?= count($terlambat) ?> peminjaman terlambat</strong> yang perlu ditindaklanjuti hari ini.
			<?php elseif ($dipinjam): ?>
				<?= $dipinjam ?> buku sedang dipinjam dan semuanya masih dalam batas waktu.
			<?php else: ?>
				Rak sedang penuh: belum ada buku yang dipinjam.
			<?php endif; ?>
		</p>
	</div>
	<div class="hero-actions">
		<a href="?page=transaksi&aksi=tambahtransaksi" class="btn btn-primary"><i class="fa fa-plus"></i> Catat Peminjaman</a>
		<a href="?page=buku&aksi=tambah" class="btn btn-default"><i class="fa fa-book"></i> Tambah Buku</a>
		<a href="?page=anggota&aksi=tambahanggota" class="btn btn-default"><i class="fa fa-user-plus"></i> Anggota Baru</a>
	</div>
</div>

<div class="row stat-row">
	<?php foreach ([
		['buku', 'fa-book', $judul_buku, 'Judul buku', "$eksemplar eksemplar tersedia", 'ink'],
		['anggota', 'fa-users', $anggota, 'Anggota terdaftar', 'Siswa yang bisa meminjam', 'green'],
		['transaksi', 'fa-exchange', $dipinjam, 'Sedang dipinjam', $jatuh_tempo ? "$jatuh_tempo jatuh tempo ≤ 2 hari" : 'Tidak ada yang mendesak', 'gold'],
		['transaksi', 'fa-clock-o', count($terlambat), 'Terlambat', 'Potensi denda ' . rupiah($potensi_denda), 'red'],
	] as [$link, $ikon, $angka, $label, $catatan, $warna]): ?>
	<div class="col-lg-3 col-sm-6">
		<a href="?page=<?= $link ?>" class="stat stat-<?= $warna ?>">
			<i class="fa <?= $ikon ?>"></i>
			<strong data-count="<?= $angka ?>"><?= $angka ?></strong>
			<span class="label-stat"><?= $label ?></span>
			<small><?= e($catatan) ?></small>
		</a>
	</div>
	<?php endforeach; ?>
</div>

<div class="row">
	<div class="col-md-8">
		<div class="panel panel-default">
			<div class="panel-heading"><h4>Tren Peminjaman</h4><small>12 bulan s.d. <?= $nama_bulan[(int) $akhir->format('n')] . ' ' . $akhir->format('Y') ?></small></div>
			<div class="panel-body"><div id="chart-tren" style="height:260px"></div></div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="panel panel-default">
			<div class="panel-heading"><h4>Status Sirkulasi</h4><small><?= array_sum($status) ?> transaksi</small></div>
			<div class="panel-body">
				<div id="chart-status" style="height:180px"></div>
				<ul class="legend">
					<?php foreach ($status as $s => $n): ?>
						<li><i class="dot dot-<?= strtolower($s) ?>"></i><?= $s === 'Lunas' ? 'Ganti rugi lunas' : $s ?><b><?= $n ?></b></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-6">
		<div class="panel panel-default">
			<div class="panel-heading"><h4>Perlu Ditindaklanjuti</h4><a href="?page=transaksi" class="link-more">Semua peminjaman →</a></div>
			<div class="panel-body no-pad">
				<?php if (!$terlambat): ?>
					<p class="empty-inline"><i class="fa fa-check-circle"></i> Tidak ada peminjaman yang terlambat.</p>
				<?php else: ?>
				<table class="table table-list">
					<?php foreach (array_slice($terlambat, 0, 6) as $t): ?>
					<tr>
						<td><strong><?= e($t['nama']) ?></strong><small><?= e($t['judul']) ?></small></td>
						<td class="text-right"><span class="pill pill-red"><?= (int) $t['hari'] ?> hari</span><small><?= rupiah($t['hari'] * $tarif_denda) ?></small></td>
					</tr>
					<?php endforeach; ?>
				</table>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="col-md-3 col-sm-6">
		<div class="panel panel-default">
			<div class="panel-heading"><h4>Paling Dicari</h4></div>
			<div class="panel-body no-pad">
				<ol class="rank">
					<?php foreach ($populer as $p): ?>
						<li><span><?= e($p['judul']) ?></span><b><?= $p['total'] ?>×</b></li>
					<?php endforeach; ?>
					<?php if (!$populer): ?><li class="empty-inline">Belum ada peminjaman.</li><?php endif; ?>
				</ol>
			</div>
		</div>
	</div>
	<div class="col-md-3 col-sm-6">
		<div class="panel panel-default">
			<div class="panel-heading"><h4>Stok Menipis</h4></div>
			<div class="panel-body no-pad">
				<ul class="rank plain">
					<?php foreach ($stok_tipis as $b): ?>
						<li><span><?= e($b['judul']) ?><small><?= e($b['lokasi']) ?></small></span><b class="<?= $b['jumlah_buku'] ? 'warn' : 'danger' ?>"><?= $b['jumlah_buku'] ? 'sisa 1' : 'habis' ?></b></li>
					<?php endforeach; ?>
					<?php if (!$stok_tipis): ?><li class="empty-inline">Semua stok aman.</li><?php endif; ?>
				</ul>
			</div>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	Morris.Area({
		element: 'chart-tren', data: <?= json_encode($tren) ?>, xkey: 'bulan', ykeys: ['pinjam'], labels: ['Peminjaman'],
		parseTime: false, lineColors: ['#c8553d'], fillOpacity: 0.15, lineWidth: 2.5, pointSize: 4,
		gridTextFamily: 'Plus Jakarta Sans', gridTextColor: '#8b8475', gridLineColor: '#ece5d6', hideHover: 'auto', resize: true
	});
	<?php if (array_sum($status)): ?>
	Morris.Donut({
		element: 'chart-status', resize: true,
		data: <?= json_encode(array_map(fn($s, $n) => ['label' => $s, 'value' => $n], array_keys($status), $status)) ?>,
		colors: ['#e0b04f', '#2f6f5e', '#c8553d', '#4f7a9a']
	});
	<?php endif; ?>
	// animasi hitung angka statistik
	document.querySelectorAll('[data-count]').forEach(function (el) {
		var target = +el.dataset.count, t0 = null;
		if (!target || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		requestAnimationFrame(function step(ts) {
			t0 = t0 || ts;
			var p = Math.min((ts - t0) / 700, 1);
			el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
			if (p < 1) requestAnimationFrame(step);
		});
	});
});
</script>
