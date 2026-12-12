<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="panel">
            <h1 class="h4 fw-bold mb-1 text-center">Daftar Akun Baru</h1>
            <p class="text-secondary text-center mb-4">
                Akun baru otomatis memperoleh peran pelanggan.
            </p>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $pesan): ?>
                            <li><?= esc($pesan) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('daftar') ?>">
                <?= csrf_field() ?>

                <label class="form-label fw-semibold" for="name">Nama lengkap</label>
                <input class="form-control mb-3" type="text" id="name" name="name" required
                       minlength="3" maxlength="100" value="<?= esc(old('name')) ?>">

                <label class="form-label fw-semibold" for="email">Surat elektronik</label>
                <input class="form-control mb-3" type="email" id="email" name="email" required
                       autocomplete="email" value="<?= esc(old('email')) ?>">

                <label class="form-label fw-semibold" for="phone">Nomor telepon</label>
                <input class="form-control mb-3" type="tel" id="phone" name="phone"
                       minlength="9" maxlength="25" value="<?= esc(old('phone')) ?>">

                <label class="form-label fw-semibold" for="address">Alamat</label>
                <textarea class="form-control mb-3" id="address" name="address" rows="3"
                          maxlength="255"><?= esc(old('address')) ?></textarea>

                <label class="form-label fw-semibold" for="password">Kata sandi</label>
                <input class="form-control mb-1" type="password" id="password" name="password" required
                       minlength="8" autocomplete="new-password">
                <div class="form-text mb-3">Minimal delapan karakter.</div>

                <label class="form-label fw-semibold" for="password_confirm">Ulangi kata sandi</label>
                <input class="form-control mb-4" type="password" id="password_confirm" name="password_confirm"
                       required minlength="8" autocomplete="new-password">

                <button class="btn btn-se-accent w-100" type="submit">Daftar</button>
            </form>

            <p class="text-center text-secondary mt-4 mb-0">
                Sudah memiliki akun? <a href="<?= base_url('masuk') ?>">Masuk di sini</a>.
            </p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
