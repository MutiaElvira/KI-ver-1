<?php
require_once __DIR__ . "/../../function.php";
start_secure_session();
if (empty($_SESSION['admin']) && empty($_SESSION['petugas'])) {
    header("location:../../login.php");
    exit;
}
if (empty($_SESSION['admin'])) {
    $redirect_url = '../../index.php';
    include __DIR__ . '/../../403.php';
    exit;
}
request_log();
?>
<?php
if (isset($_POST['submit']))
{?>

 <?php


	$koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);


	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_data_buku(".date('d-m-Y').").xls");
	
	$bln = $_POST['bln'] === 'all' ? 'all' : (int) $_POST['bln'];
	$thn = (int) $_POST['thn'];

?>	

<body>
<center>
<h2>Laporan Data Buku Bulan <?php echo $bln;?> Tahun <?php echo $thn;?></h2>
</center>
<table border="1">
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
										
                                        </tr>
                               
	
	<?php
		$no = 1;
		$sql = report_query('tb_buku', 'tanggal_input', $bln, $thn);
		while ($data = $sql->fetch_assoc()) {
									

	?>

						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['pengarang']); ?></td>
							<td><?php echo e($data['penerbit']); ?></td>
							<td><?php echo e($data['tahun_terbit']); ?></td>
							<td><?php echo ($data['isbn']);?></td>
							<td><?php echo e($data['jumlah_buku']); ?></td>
							<td><?php echo e($data['lokasi']); ?></td>
							<td><?php echo e($data['tanggal_input']); ?></td>
							
						
							
						</tr>
					
	<?php
	
	}
	
	?>
	
	</table>
	</body>
	<?php 
	}
	?>
	
	<?php

		$koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);

	

	$bln = $_POST['bln'] === 'all' ? 'all' : (int) $_POST['bln'];
	$thn = (int) $_POST['thn'];
	?>
	
	<?php
	if ($bln == 'all') {
		?>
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
										
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$sql = report_query('tb_buku', 'tanggal_input', 'all', $thn);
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
							
						
						
							
						</td>
						</tr>
						<?php 
						}
						?>

					</tbody>
                    </table>
					</div>
					
					
					<?php
					}
					else{ ?>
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
										
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$sql = report_query('tb_buku', 'tanggal_input', $bln, $thn);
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
							
						
				</td>
						</tr>
						<?php 
		}
		?>
    </tbody>
	</table>
</div>
	
	<?php

}

?>