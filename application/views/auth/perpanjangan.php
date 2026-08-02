<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow">
                <div class="card-header text-dark text-center">
                    <h4>Form Perpanjangan KTA</h4>
                </div>
                <div class="card-body">

                    <?= $this->session->flashdata('message'); ?>

                    <form method="post" enctype="multipart/form-data" action="<?= base_url('auth/perpanjangan'); ?>">
                        <div class="form-group">
                            <label for="email">Email yang Terdaftar</label>
                            <input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>"
                                required>
                            <?= form_error('email', '<small class="text-danger pl-2">', '</small>'); ?>
                        </div>

                        <div class="form-group">
                            <label for="metode">Metode Pembayaran</label>
                            <select name="metode" class="form-control" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="bukti_pembayaran">Upload Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-warning btn-block">Ajukan Perpanjangan</button>
                        <a href="<?= base_url('auth'); ?>" class="btn btn-dark btn-block">Kembali ke Login</a>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>