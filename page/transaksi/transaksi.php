
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           <h4>Data Transaksi Pinjam</h4>
                        </div>
                        <div class="panel-body">
						<div class="row">
	<div class="col-md-12">
		<a href="?page=transaksi&aksi=tambahtransaksi" class="btn btn-primary" >Tambah Transaksi Peminjaman</a>
		<p></p>
	 <div class="content-panel">
	 

                            <div class="table-responsive">
                                <table  class="display table table-bordered" id="transaksi">
								
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Nis</th>
                                            <th>Nama Peminjam</th>
											<th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
											<th>Terlambat</th>
											
											<th>Status</th>
											
											<th>Aksi</th>
                                        </tr>
                                    </thead>
									
						<tbody>
							
						<?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from tb_transaksi where status='Pinjam'");
									while ($data = $sql->fetch_assoc()) {
									
									
										
									?>
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td>
								<?php 
								
								$denda2 = $koneksi -> query("select * from tb_denda");
								$denda3 = $denda2 -> fetch_assoc();
								$denda4 = $denda3['denda'];
							
								
								
								
								$tanggal_dateline2 = $data['tanggal_kembali'];
								$tanggal_kembali = date('Y-m-d');
								
								$lambat = terlambat($tanggal_dateline2, $tanggal_kembali);
								$denda1 = $lambat * $denda4;
								
								if ($lambat>0) {
									echo "
									
									<font color='red'>$lambat hari<br>(Rp $denda1)</font>
									";
								}else{
									echo $lambat." Hari";
								}
								
								?>
								
							</td>
							<td><?php echo e($data['status']); ?></td>
					
							
							<td>
							
							
							<form method="post" action="?page=transaksi&aksi=kembali" style="display:inline" onsubmit="return confirm('Apakah benar buku ini sudah dikembalikan?')">
								<?= csrf_field() ?>
								<input type="hidden" name="id" value="<?= e($data['id']) ?>">
								<button type="submit" class="btn btn-info">Kembali</button>
							</form>
							<form method="post" action="?page=transaksi&aksi=perpanjang" style="display:inline" onsubmit="return confirm('Apakah batas waktu peminjaman akan diperpanjang?')">
								<?= csrf_field() ?>
								<input type="hidden" name="id" value="<?= e($data['id']) ?>">
								<button type="submit" class="btn btn-danger">Perpanjang</button>
							</form>
							<form method="post" action="?page=transaksi&aksi=hilang" style="display:inline">
								<?= csrf_field() ?>
								<input type="hidden" name="id" value="<?= e($data['id']) ?>">
								<button type="submit" class="btn btn-primary">Hilang</button>
							</form>
							</td>
							
						</td>
						</tr>
									<?php }
									
									?>

										   </tbody>
                                </table>
								
								
								</div> 
								
								
								</section>
								</section>