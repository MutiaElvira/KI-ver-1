
 
 <?php
 $id = (int) ($_GET['id'] ?? 0);
 $stmt = $koneksi->prepare("SELECT * FROM tb_buku WHERE id=?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $sql = $stmt->get_result();
 $tampil = $sql->fetch_assoc();

  $lokasi = $tampil['lokasi'];
  $tahun2 = $tampil['tahun_terbit'];
 
 
 ?>
 
 <div class="panel panel-default">
	<div class="panel-heading">
	Ubah Buku
	</div>

	<div class="panel-body">
	<div class="row">
	<div class="col-md-12">
							
							
							<div class="body">
							
							<form method="POST">
							<?= csrf_field() ?>
							
							<label for="">Judul Buku</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="judul" value="<?php echo e($tampil['judul']);?>" class="form-control" />
                          	 
								</div>
                            </div>
							
							<label for="">Pengarang</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="pengarang" value="<?php echo e($tampil['pengarang']);?>" class="form-control" />
                                     
									 
							</div>
                            </div>
							
							<label for="">Penerbit</label>
							 <div class="form-group">
                               <div class="form-line">
                               <input type="text" name="penerbit" value="<?php echo e($tampil['penerbit']);?>" class="form-control" />
                                        
                                  
                            </div>
							</div>
							
							<label for="">Tahun Terbit</label>
							 <div class="form-group">
                               <div class="form-line">
                               <select class="form-control" name="tahun">  
							   <?php
								$tahun = date("Y");
								for ($i=$tahun-29; $i <= $tahun; $i++){
									
									if($i==$tahun2) {
									echo'<option value="'.$i.'"selected>'.$i.'</option>';	
									
									}else{
										
									echo'<option value="'.$i.'">'.$i.'</option>';
									}
								}
							   ?>
							   </select>
							   </div>
							   </div>
							   
							   
							
							<label for="">ISBN</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="isbn" value="<?php echo e($tampil['isbn']);?>" class="form-control" />
                                     
									 
							</div>
                            </div>
							
							<label for="">Jumlah Buku</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="number" name="jumlah" value="<?php echo e($tampil['jumlah_buku']);?>" class="form-control" />
                                     
									 
							</div>
                            </div>
							
							
					<label for="">Lokasi Buku</label>
                            <div class="form-group">
                               <div class="form-line">
                                <select name="lokasi" value="<?php echo e($tampil['lokasi']);?>" class="form-control" />
							
								<?php
								
								$sql = $koneksi -> query("select * from tb_lokasibuku order by lokasi");
								while ($data=$sql->fetch_assoc()) {
									echo "<option value='" . e($data['lokasi']) . "'>" . e($data['lokasi']) . "</option>";
								}
								?>
								</select>
                                     
									 
							</div>
                            </div>
							
							
							<label for="">Tanggal Input</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="date" name="tanggal" value="<?php echo e($tampil['tanggal_input']);?>" class="form-control" />
                                     
							</div>
                            </div>
							
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
							
							
							
						<?php
							
							if (isset($_POST['simpan'])) {
								csrf_check();
								
								$judul= $_POST['judul'];
								$pengarang= $_POST['pengarang'];
								$penerbit= $_POST['penerbit'];
								$tahun= $_POST['tahun'];
								$isbn= $_POST['isbn'];
								$jumlah= $_POST['jumlah'];
								
								$lokasi= $_POST['lokasi'];
								
								
								$tanggal= $_POST['tanggal'];
								
								$stmt = $koneksi->prepare("
									UPDATE tb_buku
									SET judul=?, pengarang=?, penerbit=?, tahun_terbit=?, isbn=?, jumlah_buku=?, lokasi=?, tanggal_input=?
									WHERE id=?
								");
								$stmt->bind_param("sssssissi", $judul, $pengarang, $penerbit, $tahun, $isbn, $jumlah, $lokasi, $tanggal, $id);
								$sql2 = $stmt->execute();
								
								if ($sql2) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=buku";
										</script>
										
										<?php
								}
							}
							?>
										
										
										
								
								
								
								
								
