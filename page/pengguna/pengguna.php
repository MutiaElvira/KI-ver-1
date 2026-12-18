
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           <h4>Data Pengguna</h4>
                        </div>
                        <div class="panel-body">
						<div class="row">
	<div class="col-md-12">
	 <div class="content-panel">
	 

                            <div class="table-responsive">
                                <table  class="display table table-bordered" id="pengguna">
								
 
                                    <thead>
                                        <tr>
											<th>No</th>
											<th>Username</th>
                                            <th>Nama</th>
                                            <th>Level</th>
                                            <th>Foto</th>
											<th>Aksi</th>
											
                                        </tr>
                                    </thead>

                                
                                    <tbody>
									
									<?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from tb_pengguna");
									while ($data = $sql->fetch_assoc()) {
										
									?>
									
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo e($data['username']) ?></td>
											<td><?php echo e($data['nama']) ?></td>
											<td><?php echo e($data['level']) ?></td>
											<td><img src="img/<?php echo e($data['foto']) ?>"width="50" height="50" alt=""> </td>
										
											<td>
											<a href="?page=pengguna&aksi=ubahpengguna&id=<?php echo e($data['id']) ?>" class="btn btn-success" >Ubah</a>
											<form method="post" action="?page=pengguna&aksi=hapuspengguna" style="display:inline" onsubmit="return confirm('Apakah anda yakin akan menghapus data ini?')">
												<?= csrf_field() ?>
												<input type="hidden" name="id" value="<?= e($data['id']) ?>">
												<button type="submit" class="btn btn-danger">Hapus</button>
											</form>
											</td>
                                        </tr>
									<?php }?>

										   </tbody>
                                </table>
								<a href="?page=pengguna&aksi=tambahpengguna" class="btn btn-primary" >Tambah</a>
								</div> 