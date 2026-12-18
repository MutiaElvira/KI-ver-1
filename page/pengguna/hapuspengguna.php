 <?php
 csrf_check();
 $id = (int) ($_POST['id'] ?? 0);
 $stmt = $koneksi->prepare("DELETE FROM tb_pengguna WHERE id=?");
 $stmt->bind_param("i", $id);
 $sql = $stmt->execute();

 if ($sql) {
 
 ?>
 
 
	<script type="text/javascript">
	alert("Data Berhasil Dihapus");
	window.location.href="?page=pengguna";
	</script>
	
 <?php
 
 }
 
 ?>