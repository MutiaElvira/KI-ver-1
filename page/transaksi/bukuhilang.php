<!-- Advanced Tables -->
<div class="panel panel-default">
    <div class="panel-heading">
        <h4>Data Buku Hilang</h4>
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
                                    <th>Status</th>
                                    <th>Ganti Rugi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php 
                                    $no = 1;
                                    $sql = $koneksi->query("SELECT * FROM tb_transaksi WHERE status='Hilang'");
                                    while ($data = $sql->fetch_assoc()) {
                                        $id = $data['id'];
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($data['judul']); ?></td>
                                    <td><?= htmlspecialchars($data['nis']); ?></td>
                                    <td><?= htmlspecialchars($data['nama']); ?></td>
                                    <td><?= htmlspecialchars($data['tanggal_pinjam']); ?></td>
                                    <td><?= htmlspecialchars($data['tanggal_kembali']); ?></td>
                                    <td><?= htmlspecialchars($data['lambat']) . ' hari'; ?></td>
                                    <td><?= htmlspecialchars($data['denda']); ?></td>
                                    <td><?= htmlspecialchars($data['status']); ?></td>

                                    <td>
                                        <input type="number"
                                            id="ganti_rugi<?= $id; ?>"
                                            min="0"
                                            step="1"
                                            class="form-control input-ganti-rugi"
                                            style="width: 120px;"
                                            placeholder="Harga Buku">
                                    </td>

                                    <td>
                                        <button type="button" 
                                                class="btn btn-primary btn-sm btn-bayar"
                                                data-id="<?= $id; ?>"
                                                data-judul="<?= htmlspecialchars($data['judul']); ?>">
                                            Bayar
                                        </button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <div class="panel-footer">
                            <p class="text-muted"><strong>Keterangan Denda:</strong></p>
                            <p class="small">
								- Keterlambatan pengembalian buku yang disebabkan oleh kesalahan atau kelalaian peminjam ini dapat dikenakan sanksi berupa denda sebesar Rp. 2.000,- (duaribu rupiah) per hari per eksemplar.<br>
                                - Buku yang berstatus <em>"Hilang"</em> wajib dikenakan sanksi berupa denda keterlambatan (jika ada)
                                dan ganti rugi.<br>- Opsi ganti rugi adalah mengganti dengan buku yang sama atau membayar sejumlah uang
                                seharga buku.<br>- Batas tempo peminjaman selama 1 minggu.<br>- Batas tempo perpanjang selama 1 minggu.
                            </p>
                        </div>

                    </div> <!-- /.table-responsive -->
                </div> <!-- /.content-panel -->
            </div> <!-- /.col -->
        </div> <!-- /.row -->
    </div> <!-- /.panel-body -->
</div> <!-- /.panel -->

<!-- ===== Script Tambahan ===== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn-bayar');

    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const judul = this.dataset.judul;
            const input = document.getElementById('ganti_rugi' + id);
            const gantiRugi = input.value.trim();

            if (gantiRugi === '' || isNaN(gantiRugi) || gantiRugi < 0) {
                alert('Masukkan nominal ganti rugi yang valid!');
                input.focus();
                return;
            }

            // Konfirmasi sebelum lanjut
            if (!confirm(`Proses pembayaran ganti rugi sebesar Rp${gantiRugi}?`)) return;

            const form = document.createElement('form');
            form.method = 'post';
            form.action = '?page=transaksi_hilang&aksi=gantirugi';
            form.innerHTML = `
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="${id}">
                <input type="hidden" name="ganti_rugi" value="${gantiRugi}">
                <input type="hidden" name="judul" value="${encodeURIComponent(judul)}">
            `;
            document.body.appendChild(form);
            form.submit();
        });
    });
});
</script>