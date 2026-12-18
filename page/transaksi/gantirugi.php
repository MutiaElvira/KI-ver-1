<?php
csrf_check();
$id = (int) ($_POST['id'] ?? 0);
$ganti_rugi = max(0, (int) ($_POST['ganti_rugi'] ?? 0));

$stmt = $koneksi->prepare("UPDATE tb_transaksi SET status='Lunas', ganti_rugi=? WHERE id=? AND status='Hilang'");
$stmt->bind_param("ii", $ganti_rugi, $id);
$stmt->execute();
?>
<script type="text/javascript">
alert("Proses Ganti Rugi Buku Berhasil");
window.location.href="?page=transaksi_gantirugi";
</script>
