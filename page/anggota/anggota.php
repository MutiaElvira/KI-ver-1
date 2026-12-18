

	   
  
                        
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                         <h4>Data Anggota</h4>
                        </div>
                        <div class="panel-body">
						<div class="row">
						<div class="col-md-12">
							<a href="?page=anggota&aksi=tambahanggota" class="btn btn-primary" >Tambah Data Anggota</a>
							<p></p>
						<div class="content-panel">
	 

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="anggota">
								
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NIS</th>
                                            <th>Nama</th>
                                            <th>Tempat Lahir</th>
											<th>Tanggal Lahir</th>
                                            <th>Jenis Kelamin</th>
											<th>Kelas</th>
											
											<th>Aksi</th>
                                        </tr>
                                    </thead>
									
						<tbody>
							
						<?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from tb_anggota");
									while ($data = $sql->fetch_assoc()) {
									
									
										
									?>
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tempat_lahir']); ?></td>
							<td><?php echo e($data['tanggal_lahir']); ?></td>
							<td><?php echo e($data['jenis_kelamin']); ?></td>
							<td><?php echo e($data['kelas']); ?></td>
					
							
							<td>
							
							
							<a href="?page=anggota&aksi=ubahanggota&id=<?php echo e($data['nis']) ?>" class="btn btn-success" >Ubah</a>
							<form method="post" action="?page=anggota&aksi=hapusanggota" style="display:inline" onsubmit="return confirm('Apakah anda yakin akan menghapus data ini?')">
								<?= csrf_field() ?>
								<input type="hidden" name="id" value="<?= e($data['nis']) ?>">
								<button type="submit" class="btn btn-danger">Hapus</button>
							</form>
							</td>
							
						</td>
						</tr>
									<?php }?>

										   </tbody>
                                </table>
								
								
								
								</div> 
								
								
								</section>
								</section>
								
								