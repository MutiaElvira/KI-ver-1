<div class="panel panel-default">
    <div class="panel-heading">
        Tambah Pengguna Baru
    </div>

    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                <div class="body">
                    <form method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <label for="">Username / Email</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input required 
                                       type="text" 
                                       name="username" 
                                       class="form-control" 
                                       placeholder="Email atau Username (min 8 karakter)"
                                       pattern="^([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}|[a-zA-Z0-9_]{8,})$"
                                       title="Masukkan alamat email yang valid atau username minimal 5 karakter (tanpa spasi/simbol)" />
                            </div>
                        </div>
                        
                        <label for="">Nama Lengkap</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input required type="text" name="nama" class="form-control" placeholder="Nama Lengkap" />
                            </div>
                        </div>
                        
                        <label for="">Password</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input required type="password" name="password" class="form-control" placeholder="Masukkan Password Kuat" />
                            </div>
                            <small class="text-danger" style="font-size: 11px;">
                                * Syarat: Minimal 8 karakter, ada Huruf Besar, Angka, & Simbol.
                            </small>
                        </div>
                        
                        <label for="">Level</label>
                        <div class="form-group">
                            <div class="form-line">
                                <select required name="level" class="form-control show-tick">
                                    <option value="">-- Pilih Level --</option>
                                    <option value="admin">Admin</option>
                                    <option value="petugas">Petugas</option>
                                </select>
                            </div>
                        </div>
                        
                        <label for="">Foto</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input required type="file" name="foto" class="form-control" accept="image/*" />
                            </div>
                        </div>
                        
                        <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary">
                    </form>

                    <?php
                    if (isset($_POST['simpan'])) {
                        csrf_check();
                        
                        // pakai input mentah: query di bawah sudah prepared statement
                        $username = trim($raw_post['username']);
                        $nama     = $raw_post['nama'];
                        $password = $_POST['password'];
                        $level    = $_POST['level'] === 'admin' ? 'admin' : 'petugas';
                        $status   = 'aktif';
                        // email wajib unik di tabel; username biasa diberi email lokal
                        $email    = filter_var($username, FILTER_VALIDATE_EMAIL) ? $username : $username . '@epustaka.local';
                        
                        // --- 1. VALIDASI USERNAME / EMAIL (PHP SIDE) ---
                        // Regex ini mengecek: Apakah format email ATAU apakah alfanumerik min 5 karakter
                        $pattern = "/^([a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}|[a-z0-9_]{5,})$/i";
                        if (!preg_match($pattern, $username)) {
                            echo "<script>alert('GAGAL: Username harus berupa email valid atau minimal 5 karakter alfanumerik!');</script>";
                        } else {

                            // --- 2. VALIDASI PASSWORD (KOMPLEKSITAS) ---
                            $hurufBesar = preg_match('@[A-Z]@', $password);
                            $angka      = preg_match('@[0-9]@', $password);
                            $simbol     = preg_match('@[^\w]@', $password);
                            $panjang    = strlen($password) >= 8;

                            if(!$hurufBesar || !$angka || !$simbol || !$panjang) {
                                echo "<script>alert('GAGAL: Password tidak memenuhi syarat (Min 8 karakter, Huruf Besar, Angka, Simbol)!');</script>";
                            } else {

                                // --- 3. ENKRIPSI PASSWORD ---
                                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                                // --- 4. PROSES UPLOAD & SIMPAN ---
                                $nama_foto_baru = simpan_foto($_FILES['foto']);

                                if ($nama_foto_baru) {
                                    $stmt = $koneksi->prepare("INSERT INTO tb_pengguna (username, email, nama, password, level, status, foto) VALUES (?, ?, ?, ?, ?, ?, ?)");
                                    $stmt->bind_param("sssssss", $username, $email, $nama, $password_hash, $level, $status, $nama_foto_baru);
                                    
                                    try { $ok = $stmt->execute(); } catch (mysqli_sql_exception $ex) { $ok = false; }
                                    if ($ok) {
                                        echo "<script>
                                                alert('Data Berhasil Disimpan!');
                                                window.location.href='?page=pengguna';
                                              </script>";
                                    } else {
                                        echo "<script>alert('Gagal menyimpan: username/email sudah dipakai.');</script>";
                                    }
                                } else {
                                    echo "<script>alert('Foto harus berupa gambar JPG/PNG/GIF/WEBP maks. 2 MB!');</script>";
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