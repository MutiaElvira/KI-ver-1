<?php
csrf_check();
$id = (int) ($_POST['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT tanggal_kembali FROM tb_transaksi WHERE id=? AND status='Pinjam'");
$stmt->bind_param("i", $id);
$stmt->execute();
$trx = $stmt->get_result()->fetch_assoc();

if ($trx) {
	$tarif = (int) $koneksi->query("select denda from tb_denda limit 1")->fetch_assoc()['denda'];
	$lambat = terlambat($trx['tanggal_kembali'], date('Y-m-d'));
	$denda = $lambat * $tarif;
	$stmt = $koneksi->prepare("UPDATE tb_transaksi SET status='Hilang', lambat=?, denda=? WHERE id=? AND status='Pinjam'");
	$stmt->bind_param("iii", $lambat, $denda, $id);
	$stmt->execute();
}
?>
<script type="text/javascript">
alert("Buku ditandai hilang");
window.location.href="?page=transaksi_hilang";
</script>
