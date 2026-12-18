              <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                             <h4>Data Buku</h4>
                        </div>
                        
                        <div class="panel-body">
						<div class="row">
							
	<div class="col-md-12">
		<a href="?page=buku&aksi=tambah" class="btn btn-primary" >Tambah Data Buku</a>
		<p></p>
	 <div class="content-panel">
	 

                            <div class="table-responsive">
                                <table  class="display table table-bordered" id="transaksi">
								
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Pengarang</th>
                                            <th>Penerbit</th>
											<th>Tahun Terbit</th>
                                            <th>ISBN</th>
											<th>Jumlah Buku</th>
											<th>Lokasi Buku</th>
											<th>Tanggal Input</th>
											<th>Aksi</th>
                                        </tr>
                                    </thead>
									
									    </div>
        
									
						<tbody>
							
						<?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from tb_buku");
									while ($data = $sql->fetch_assoc()) {
										
									?>
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['pengarang']); ?></td>
							<td><?php echo e($data['penerbit']); ?></td>
							<td><?php echo e($data['tahun_terbit']); ?></td>
							<td><?php echo e($data['isbn']); ?></td>
							<td><?php echo e($data['jumlah_buku']); ?></td>
							<td><?php echo e($data['lokasi']); ?></td>
							<td><?php echo e($data['tanggal_input']); ?></td>
							
							<td>
							
							
							<a href="?page=buku&aksi=ubah&id=<?php echo e($data['id']) ?>" class="btn btn-success" >Ubah</a>
							<form method="post" action="?page=buku&aksi=hapus" style="display:inline" onsubmit="return confirm('Apakah anda yakin akan menghapus data ini?')">
								<?= csrf_field() ?>
								<input type="hidden" name="id" value="<?= e($data['id']) ?>">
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
								