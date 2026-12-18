

	   
  
                        
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                         <h4>Lokasi Buku</h4>
                        </div>
                        <div class="panel-body">
						<div class="row">
						<div class="col-md-12">
							<a href="?page=lokasibuku&aksi=tambahrak" class="btn btn-primary" >Tambah Lokasi Buku</a>
							<p></p>
						<div class="content-panel">
	 

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="anggota">
								
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Lokasi Buku</th>
                                          
											
											<th></th>
                                        </tr>
                                    </thead>
									
						<tbody>
							
						<?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from tb_lokasibuku");
									while ($data = $sql->fetch_assoc()) {
									
									
										
									?>
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['lokasi']); ?></td>
					
							
							<td>
							
							</td>
							
						</td>
						</tr>
									<?php }?>

										   </tbody>
                                </table>
								
							
								
								</div> 
								
								
								</section>
								</section>
								
								