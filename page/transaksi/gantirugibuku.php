<!-- Advanced Tables -->
<div class="panel panel-default">
    <div class="panel-heading">
        <h4>Data Ganti Rugi Buku</h4>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                <div class="content-panel">
                    <div class="table-responsive">
                        <table class="display table table-bordered" id="transaksi">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>NIS</th>
                                    <th>Nama Peminjam</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Terlambat</th>
                                    <th>Denda</th>
                                    <th>Ganti Rugi</th>
                                    <th>Total Pembayaran</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php 
                                $no = 1;
                                // Pastikan status sesuai dengan update dari gantirugi.php ('Lunas')
                                // Diperlukan juga 'Selesai' jika ada transaksi selesai lain
                                $sql = $koneksi->query("SELECT * FROM tb_transaksi WHERE status IN ('Selesai', 'Lunas')");
                                while ($data = $sql->fetch_assoc()) {
                                    
                                    // Ambil nilai denda dan ganti_rugi dari database
                                    // Gunakan intval atau floatval untuk memastikan ini adalah angka.
                                    $denda = isset($data['denda']) ? floatval($data['denda']) : 0;
                                    // Nilai ganti_rugi kini sudah tersimpan berkat perbaikan di gantirugi.php
                                    $ganti_rugi = isset($data['ganti_rugi']) ? floatval($data['ganti_rugi']) : 0; 

                                    // hitung total pembayaran
                                    $total = $denda + $ganti_rugi;
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo e($data['judul']); ?></td>
                                    <td><?php echo e($data['nis']); ?></td>
                                    <td><?php echo e($data['nama']); ?></td>
                                    <td><?php echo e($data['tanggal_pinjam']); ?></td>
                                    <td><?php echo e($data['tanggal_kembali']); ?></td>
                                    <td><?php echo e($data['lambat']).'hari'; ?></td>
                                    <td><?php echo "Rp " . number_format($denda, 0, ',', '.'); ?></td>
                                   
                                    <td><?php
                                        // $ganti_rugi sudah dihitung di atas
                                        echo "Rp ". number_format($ganti_rugi, 0, ',', '.');
                                    ?></td>
							
							        <td><?php
							            // $total sudah dihitung di atas
							            echo "Rp ". number_format($total, 0, ',', '.');
                                    ?></td>
                                    
							        <td><?php echo htmlspecialchars($data['status']); ?></td>
                                    
                                    
							
							
							
						
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div> <!-- /.table-responsive -->
                </div> <!-- /.content-panel -->
            </div> <!-- /.col -->
        </div> <!-- /.row -->
    </div> <!-- /.panel-body -->
</div> <!-- /.panel -->
                    