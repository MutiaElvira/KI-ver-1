<?php
csrf_check();
$id = (int) ($_POST['id'] ?? 0);

// Ambil data asli dari database (LEBIH AMAN)
$stmt = $koneksi->prepare("SELECT tanggal_kembali, lambat FROM tb_transaksi WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

$tanggal_kembali = $data['tanggal_kembali'];
$lambat          = $data['lambat'];

$hari_ini = date("Y-m-d");

// Hitung sisa hari menuju jatuh tempo
$sisa_hari = (strtotime($tanggal_kembali) - strtotime($hari_ini)) / (60 * 60 * 24);

/* ================= VALIDASI ================= */

// 1. Sudah terlambat
if ($lambat > 0) {
?>
<script>
alert("Pinjaman sudah terlambat. Silakan kembalikan buku terlebih dahulu.");
window.location.href='?page=transaksi';
</script>
<?php
exit;
}

// 2. Perpanjangan terlalu awal (misal masih > 2 hari)
if ($sisa_hari > 2) {
?>
<script>
alert("Perpanjangan hanya dapat dilakukan maksimal 2 hari sebelum jatuh tempo.");
window.location.href='?page=transaksi';
</script>
<?php
exit;
}

// 3. Sudah melewati tanggal kembali
if ($sisa_hari < 0) {
?>
<script>
alert("Tanggal kembali sudah terlewati. Perpanjangan tidak diperbolehkan.");
window.location.href='?page=transaksi';
</script>
<?php
exit;
}

/* ================= PROSES PERPANJANGAN ================= */

// Tambah 7 hari
$hari_next = date("Y-m-d", strtotime($tanggal_kembali . " +7 days"));

$stmt = $koneksi->prepare("UPDATE tb_transaksi SET tanggal_kembali=? WHERE id=?");
$stmt->bind_param("si", $hari_next, $id);
$sql = $stmt->execute();

if ($sql) {
?>
<script>
alert("Perpanjangan berhasil. Masa pinjam ditambah 7 hari.");
window.location.href='?page=transaksi';
</script>
<?php
} else {
?>
<script>
alert("Perpanjangan gagal.");
window.location.href='?page=transaksi';
</script>
<?php
}
?>
