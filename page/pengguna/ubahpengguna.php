

<?php
 $id = (int) ($_GET['id'] ?? 0);
 $stmt = $koneksi->prepare("SELECT * FROM tb_pengguna WHERE id=?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $sql2 = $stmt->get_result();
 $tampil = $sql2->fetch_assoc();
 
 $level = $tampil['level'];
 $status = $tampil['status'] ?? 'aktif';

 
 
 
 ?>
 
  <div class="panel panel-default">
	<div class="panel-heading">
	Ubah Pengguna
	</div>

	<div class="panel-body">
	<div class="row">
	<div class="col-md-12">
							
							
							<div class="body">

							<form method="POST" enctype="multipart/form-data">
							<?= csrf_field() ?>
							
							<label for="">Username</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="username" value="<?php echo e($tampil['username']); ?>" class="form-control" />
                          	 
								</div>
                            </div>

                            <label for="status">Status Akun</label>
                            <div class="form-group">
                            	<select id="status" name="status" class="form-control" required>
                            		<option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            		<option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            	</select>
                            </div>
							
							<label for="">Nama</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="nama" value="<?php echo e($tampil['nama']); ?>" class="form-control" />
                                     
									 
							</div>
                            </div>
							
							
							<label for="">Level</label>
							 <div class="form-group">
                               <div class="form-line">
                                    <select name="level" class="form-control show-tick">
								
										<option value="ks" <?php if ($level=='ks') {echo "selected"; } ?>>Super Admin</option>
										<option value="admin" <?php if ($level=='admin') {echo "selected"; } ?>>Administrator</option>
										<option value="petugas" <?php if ($level=='petugas') {echo "selected"; } ?>>Petugas</option>
                               
										<select name="level" class="form-control" required>
							
						</select>
                     
                                    </select>
                            </div>
							</div>
							
							<label for="">Foto</label>
                            <div class="form-group">
                               <div class="form-line">
                                <img src="img/<?php echo e($tampil['foto']); ?> "width="50" height="50"  alt="">
									 
							</div>
                            </div>
							
							
							<label for="">Ganti Foto</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="file" name="foto" class="form-control" />
									 
							</div>
                            </div>
							
						
							
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
							
							
							
							<?php
							
							if (isset($_POST['simpan'])) {
								csrf_check();
								
								$username= $_POST['username'];
								$nama= $_POST['nama'];
								
								$level= $_POST['level'];
								$status= $_POST['status'] === 'nonaktif' ? 'nonaktif' : 'aktif';
								
								$foto= $_FILES['foto']['name'];
								$lokasi= $_FILES['foto']['tmp_name'];
								
								if (!empty($lokasi)) {
								$foto = simpan_foto($_FILES['foto']);
								if (!$foto) { echo "<script>alert('Foto harus berupa gambar JPG/PNG/GIF/WEBP maks. 2 MB!');</script>"; return; }
								
								
								
								$stmt = $koneksi->prepare("UPDATE tb_pengguna SET username=?, nama=?, level=?, status=?, foto=? WHERE id=?");
								$stmt->bind_param("sssssi", $username, $nama, $level, $status, $foto, $id);
								$sql = $stmt->execute();
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=pengguna";
										</script>
										
										<?php
								}
							
								}
								
								else {
									
								$stmt = $koneksi->prepare("UPDATE tb_pengguna SET username=?, nama=?, level=?, status=? WHERE id=?");
								$stmt->bind_param("ssssi", $username, $nama, $level, $status, $id);
								$sql = $stmt->execute();
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=pengguna";
										</script>
										
										<?php
								}
							
								}
							
							}
							?>
										
										
										
								
								
								
								
								
