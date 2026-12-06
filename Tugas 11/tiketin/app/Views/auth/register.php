<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                <div class="text-center mb-4">
                    <span class="brand-badge d-inline-block mb-2"><i class="bi bi-person-plus-fill me-1"></i>REGISTRASI</span>
                    <h4 class="fw-bold mb-1" style="color: var(--tkt-primary);">Buat Akun Pelanggan TIKETIN</h4>
                    <p class="small text-muted mb-0">Nikmati kemudahan pemesanan tiket acara dan akses E-Ticket QR Code</p>
                </div>

                <form action="<?= base_url('auth/register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= old('name') ?>" class="form-control" placeholder="Contoh: Maleka Ghaniya" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Alamat Email Aktif</label>
                            <input type="email" name="email" value="<?= old('email') ?>" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Nomor Telepon / WA</label>
                            <input type="text" name="phone" value="<?= old('phone') ?>" class="form-control" placeholder="0812xxxxxxxx" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Daftar Akun Pelanggan
                    </button>
                </form>

                <div class="text-center small mt-4">
                    Sudah memiliki akun? <a href="<?= base_url('login') ?>" class="fw-bold text-decoration-none">Login di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
