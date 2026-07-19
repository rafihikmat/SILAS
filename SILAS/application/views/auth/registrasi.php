<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5 col-lg-7 mx-auto">
        <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
                <div class="col-lg">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h1 mb-4">
                                <a href="<?= base_url('Home') ?>" style="color: #FFD100; font-weight: bold;">SILAS</a>
                            </h1>
                            <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                        </div>

                        <form method="post" action="<?= base_url('auth/registrasi'); ?>" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Nama Lengkap *</label>
                                <input type="text" name="nama" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Password *</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Konfirmasi Password *</label>
                                <input type="password" name="password2" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Tempat & Tanggal Lahir *</label>
                                <input type="text" name="tempat_lahir" class="form-control mb-2"
                                    placeholder="Contoh: Jakarta">
                                <div class="d-flex">
                                    <select name="tgl" class="form-control mr-1">
                                        <option value="">Tanggal</option>
                                        <?php for ($i = 1; $i <= 31; $i++)
                                            echo "<option value='$i'>$i</option>"; ?>
                                    </select>
                                    <select name="bln" class="form-control mr-1">
                                        <option value="">Bulan</option>
                                        <?php
                                        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                        foreach ($bulan as $i => $b)
                                            echo "<option value='" . ($i + 1) . "'>$b</option>";
                                        ?>
                                    </select>
                                    <select name="thn" class="form-control">
                                        <option value="">Tahun</option>
                                        <?php for ($i = date('Y'); $i >= 1980; $i--)
                                            echo "<option value='$i'>$i</option>"; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Jenis Kelamin *</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-Laki">
                                    Laki-Laki
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan">
                                    Perempuan
                                </div>
                            </div>
                            <div class="form-group">
                                <label>No. Telepon *</label>
                                <input type="text" name="telepon" class="form-control">
                                <small class="text-danger">Pastikan Nomor Whatsapp Aktif.</small>
                            </div>
                            <div class="form-group">
                                <label>Status *</label>
                                <select name="status" class="form-control">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Dosen">Dosen</option>
                                    <option value="Mahasiswa S2">Mahasiswa S2</option>
                                    <option value="Mahasiswa S3">Mahasiswa S3</option>
                                    <option value="Tendik">Tendik</option>
                                    <option value="Alumni">Alumni</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Unggah Foto Diri *</label>
                                <input type="file" name="foto_diri" class="form-control-file">
                                <small class="text-danger">Max 10MB. Format jpg, png, jpeg.</small>
                            </div>
                            <div class="form-group">
                                <label>Minat *</label>
                                <select name="minat" class="form-control">
                                    <option value="">-- Pilih Minat --</option>
                                    <option value="Memanah">Memanah</option>
                                    <option value="Menembak">Menembak</option>
                                    <option value="Memanah dan Menembak">Memanah dan Menembak</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <p><label>Bukti Pembayaran *</label></p>
                                <p> <small class="text">Guna melengkapi pendaftaran, silakan transfer uang
                                        pendaftaran sebesar Rp 100.000,00 ke rekening berikut: No. Rekening: 698061956;
                                        Atas Nama: Raras Nidya Andarini. S;
                                        Bank: BNI
                                        Setelah melakukan transfer, silakan unggah bukti pembayaran pada formulir
                                        online.

                                        Catatan: Pendaftaran Anda dianggap sah setelah kami menerima bukti
                                        pembayaran.</small>
                                </p>
                                <input type="file" name="bukti_pembayaran" class="form-control-file">
                                <small class="text-danger">Max 10MB. Format pdf, jpg, png.</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
                        </form>

                        <hr>

                        <div class="text-center">
                            <a class="small" href="<?= base_url('auth'); ?>">Already have an account? Login!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>