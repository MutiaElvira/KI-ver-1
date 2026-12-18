
 
 <?php
 $id = (int) ($_GET['id'] ?? 0);
 $stmt = $koneksi->prepare("SELECT * FROM tb_denda WHERE id=?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $sql = $stmt->get_result();
 $tampil = $sql->fetch_assoc();

  $denda = $tampil['denda'];

 ?>
 
 <div class="panel panel-default">
	<div class="panel-heading">
	Ubah Denda
	</div>

	<div class="panel-body">
	<div class="row">
	<div class="col-md-12">
							
							
							<div class="body">
							
							<form method="POST">
							<?= csrf_field() ?>
							
							<label for="">Besaran Denda /Hari</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="number" name="denda" value="<?php echo e($tampil['denda']);?>" class="form-control" />
                          	 
								</div>
                            </div>
							
							
							
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
							
							
							
						<?php
							
							if (isset($_POST['simpan'])) {
								csrf_check();
								
								$denda= (int) $_POST['denda'];
								
								$stmt = $koneksi->prepare("UPDATE tb_denda SET denda=? WHERE id=?");
								$stmt->bind_param("ii", $denda, $id);
								$sql2 = $stmt->execute();
								
								if ($sql2) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=denda";
										</script>
										
										<?php
								}
							}
							?>
										
										
										
								
								
								
								
								
