<?php 

$tanggal_pinjam = date("Y-m-d");
$tujuh_hari = mktime(0,0,0, date("n"), date("j")+7, date("Y"));
$tanggal_kembali = date("Y-m-d", $tujuh_hari);

?>

<div class="panel panel-default">
	<div class="panel-heading">
		Tambah Transaksi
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
								<select required name="buku" class="form-control">
									<option value="">-- Pilih Judul Buku --</option>
									<?php
									$sql = $koneksi->query("SELECT * FROM tb_buku ORDER BY id");
									while ($data = $sql->fetch_assoc()) {
										echo "<option value='" . e($data['id'] . '.' . $data['judul']) . "'>" . e($data['judul']) . "</option>";
									}
									?>
								</select>
							</div>
						</div>

						<label for="">Nama Peminjam</label>
						<div class="form-group">
							<div class="form-line">
								<select required name="nama" class="form-control">
									<option value="">-- Pilih Nama Peminjam --</option>
									<?php
									$sql = $koneksi->query("SELECT * FROM tb_anggota ORDER BY nis");
									while ($data = $sql->fetch_assoc()) {
										echo "<option value='" . e($data['nis'] . '.' . $data['nama']) . "'>" . e($data['nis'] . ', ' . $data['nama']) . "</option>";
									}
									?>
								</select>
							</div>
						</div>

						<label for="">Tanggal Pinjam</label>
						<div class="form-group">
							<div class="form-line">
								<input type="date" name="tanggal_pinjam" class="form-control" value="<?php echo e($raw_post['tanggal_pinjam'] ?? $tanggal_pinjam); ?>">
							</div>
						</div>

						<label for="">Tanggal Kembali</label>
						<div class="form-group">
							<div class="form-line">
								<input type="date" name="tanggal_kembali" class="form-control" value="<?php echo e($raw_post['tanggal_kembali'] ?? $tanggal_kembali); ?>">
							</div>
						</div>

						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
					</form>

					<?php
					if (isset($_POST['simpan'])) {
						csrf_check();
						$tanggal_pinjam = $_POST['tanggal_pinjam'];
						$tanggal_kembali = $_POST['tanggal_kembali'];

						$buku = $_POST['buku'];
						$pecah_buku = explode(".", $buku);
						$id = $pecah_buku[0];
						$judul = $pecah_buku[1];

						$nama = $_POST['nama'];
						$pecah_nama = explode(".", $nama);
						$nis = $pecah_nama[0];
						$nama = $pecah_nama[1];

						$stmt = $koneksi->prepare("SELECT jumlah_buku FROM tb_buku WHERE id=?");
						$stmt->bind_param("i", $id);
						$stmt->execute();
						$data = $stmt->get_result()->fetch_assoc();
						$sisa = $data['jumlah_buku'];

						if ($sisa <= 0) {
							echo "<script>alert('Stok Buku Habis! Transaksi Tidak Dapat Dilakukan.'); window.location.href='?page=transaksi&aksi=tambahtransaksi';</script>";
						} else {
							$stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM tb_transaksi WHERE nama=? AND status='Pinjam'");
							$stmt->bind_param("s", $nama);
							$stmt->execute();
							$total_pinjam = (int) $stmt->get_result()->fetch_assoc()['total'];
							if ($total_pinjam >= 2) {
								echo "<script>alert('Anda sudah meminjam buku!'); window.location.href='?page=transaksi';</script>";
							} else {
								$koneksi->begin_transaction();
								$insert = $koneksi->prepare("INSERT INTO tb_transaksi(judul, nis, nama, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, ?, 'Pinjam')");
								$insert->bind_param("sssss", $judul, $nis, $nama, $tanggal_pinjam, $tanggal_kembali);
								$update = $koneksi->prepare("UPDATE tb_buku SET jumlah_buku=jumlah_buku-1 WHERE id=? AND jumlah_buku>0");
								$update->bind_param("i", $id);
								if ($insert->execute() && $update->execute() && $update->affected_rows === 1) {
									$koneksi->commit();
									echo "<script>alert('Transaksi Berhasil!'); window.location.href='?page=transaksi';</script>";
								} else {
									$koneksi->rollback();
									echo "<script>alert('Transaksi gagal. Stok berubah atau terjadi kesalahan.'); window.location.href='?page=transaksi&aksi=tambahtransaksi';</script>";
								}
							}
						}
					}
					?>

				</div>
			</div>
		</div>
	</div>
</div>
