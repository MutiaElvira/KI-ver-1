<?php
// Hitung keterlambatan & denda di server; nilai dari URL tidak dipercaya
csrf_check();
$id = (int) ($_POST['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT judul, tanggal_kembali FROM tb_transaksi WHERE id=? AND status='Pinjam'");
$stmt->bind_param("i", $id);
$stmt->execute();
$trx = $stmt->get_result()->fetch_assoc();

if ($trx) {
	$tarif = (int) $koneksi->query("select denda from tb_denda limit 1")->fetch_assoc()['denda'];
	$lambat = terlambat($trx['tanggal_kembali'], date('Y-m-d'));
	$denda = $lambat * $tarif;
	$koneksi->begin_transaction();
	$update_trx = $koneksi->prepare("UPDATE tb_transaksi SET status='Kembali', lambat=?, denda=? WHERE id=? AND status='Pinjam'");
	$update_trx->bind_param("iii", $lambat, $denda, $id);
	$update_buku = $koneksi->prepare("UPDATE tb_buku SET jumlah_buku=jumlah_buku+1 WHERE judul=?");
	$update_buku->bind_param("s", $trx['judul']);
	if ($update_trx->execute() && $update_buku->execute()) $koneksi->commit();
	else $koneksi->rollback();
}
?>
<script type="text/javascript">
alert(<?= json_encode($trx ? "Buku berhasil dikembalikan" . ($denda ? ". Denda: " . rupiah($denda) : "") : "Transaksi tidak ditemukan atau sudah diproses") ?>);
window.location.href="?page=transaksi_kembali";
</script>
