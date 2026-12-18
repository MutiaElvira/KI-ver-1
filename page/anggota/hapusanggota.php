 <?php
 csrf_check();
 $nis = (string) ($_POST['id'] ?? '');
 $stmt = $koneksi->prepare("DELETE FROM tb_anggota WHERE nis=?");
 $stmt->bind_param("s", $nis);
 $sql = $stmt->execute();

 if ($sql) {
 
 ?>
 
 
	<script type="text/javascript">
	alert("Data Berhasil Dihapus");
	window.location.href="?page=anggota";
	</script>
	
 <?php
 
 }
 
 ?>