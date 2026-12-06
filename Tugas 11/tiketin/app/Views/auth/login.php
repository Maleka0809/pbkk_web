<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                <div class="text-center mb-4">
                    <span class="brand-badge d-inline-block mb-2"><i class="bi bi-ticket-perforated-fill me-1"></i>TIKETIN</span>
                    <h4 class="fw-bold mb-1" style="color: var(--tkt-primary);">Masuk ke Akun Anda</h4>
                    <p class="small text-muted mb-0">Kelola acara, validasi QR, atau unduh E-Ticket Anda</p>
                </div>

                <form action="<?= base_url('auth/login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Email</label>
                        <input type="email" id="inpEmail" name="email" value="<?= old('email') ?>" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label small fw-semibold">Password</label>
                            <a href="<?= base_url('forgot-password') ?>" class="small text-decoration-none">Lupa Password?</a>
                        </div>
                        <input type="password" id="inpPass" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100 py-2 mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="p-3 rounded-3 bg-light border small">
                    <div class="fw-bold text-dark mb-2"><i class="bi bi-key-fill text-warning me-1"></i>Akun Pengujian 4 Role (Klik untuk Isi Otomatis):</div>
                    <div class="d-grid gap-1">
                        <button type="button" class="btn btn-outline-secondary btn-sm text-start demo-fill" data-email="admin@tiketin.id">
                            <strong>Super Admin:</strong> admin@tiketin.id
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm text-start demo-fill" data-email="organizer@tiketin.id">
                            <strong>Event Organizer:</strong> organizer@tiketin.id
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm text-start demo-fill" data-email="officer@tiketin.id">
                            <strong>Ticket Officer (QR):</strong> officer@tiketin.id
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm text-start demo-fill" data-email="malekaghaniya0809@gmail.com">
                            <strong>Customer:</strong> malekaghaniya0809@gmail.com
                        </button>
                    </div>
                    <div class="text-muted mt-2" style="font-size: 11.5px;">Password seluruh akun demo: <code>password123</code></div>
                </div>

                <div class="text-center small mt-4">
                    Belum punya akun pelanggan? <a href="<?= base_url('register') ?>" class="fw-bold text-decoration-none">Daftar Gratis</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.demo-fill').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('inpEmail').value = btn.dataset.email;
        document.getElementById('inpPass').value = 'password123';
    });
});
</script>
<?= $this->endSection() ?>
