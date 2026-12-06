<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                <h4 class="fw-bold mb-2" style="color: var(--tkt-primary);">Reset Password Akun</h4>
                <p class="small text-muted mb-4">Masukkan email terdaftar dan password baru Anda (FR-004).</p>
                <form action="<?= base_url('auth/forgot-password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Terdaftar</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password Baru (Min. 8 Karakter)</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100 py-2">Perbarui Password</button>
                </form>
                <div class="text-center small mt-3">
                    <a href="<?= base_url('login') ?>">&larr; Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
