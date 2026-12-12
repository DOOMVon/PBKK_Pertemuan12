<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="panel">
            <h1 class="h4 fw-bold mb-1 text-center">Masuk ke ShopEase</h1>
            <p class="text-secondary text-center mb-4">Gunakan surat elektronik dan kata sandi akun Anda.</p>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $pesan): ?>
                            <li><?= esc($pesan) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('masuk') ?>">
                <?= csrf_field() ?>

                <label class="form-label fw-semibold" for="email">Surat elektronik</label>
                <input class="form-control mb-3" type="email" id="email" name="email" required
                       autocomplete="email" value="<?= esc(old('email')) ?>">

                <label class="form-label fw-semibold" for="password">Kata sandi</label>
                <input class="form-control mb-4" type="password" id="password" name="password" required
                       autocomplete="current-password">

                <button class="btn btn-se-accent w-100" type="submit">Masuk</button>
            </form>

            <p class="text-center text-secondary mt-4 mb-0">
                Belum memiliki akun? <a href="<?= base_url('daftar') ?>">Daftar di sini</a>.
            </p>
        </div>

        <div class="panel mt-4">
            <h2 class="panel-judul mb-3">Akun Uji Coba</h2>
            <table class="table table-sm mb-0">
                <thead>
                    <tr><th scope="col">Peran</th><th scope="col">Surat elektronik</th><th scope="col">Kata sandi</th></tr>
                </thead>
                <tbody>
                    <tr><td>Admin</td><td><code>admin@shopease.example</code></td><td><code>rahasia123</code></td></tr>
                    <tr><td>Operator</td><td><code>operator@shopease.example</code></td><td><code>rahasia123</code></td></tr>
                    <tr><td>Pelanggan</td><td><code>bagas@shopease.example</code></td><td><code>rahasia123</code></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
