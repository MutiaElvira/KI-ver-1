
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           <h4>Data Transaksi Kembali</h4>
                        </div>
                        <div class="panel-body">
						<div class="row">
	<div class="col-md-12">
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
											<th>Denda</th>
											
											<th>Status</th>
											
                                        </tr>
                                    </thead>
									
						<tbody>
							
						<?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from tb_transaksi where status='Kembali'");
									
									while ($data = $sql->fetch_assoc()) {
									
									
										
									?>
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td><?php echo e($data['lambat']).'hari'; ?></td>
							<td><?php echo e($data['denda']); ?></td>
							<td><?php echo e($data['status']); ?></td>
					
							
							
							
						</td>
						</tr>
									<?php }
									
									?>

										   </tbody>
                                </table>
							
								</div> 
								
								
								</section>
								</section>