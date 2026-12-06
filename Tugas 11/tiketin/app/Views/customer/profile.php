<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="bg-white p-4 rounded-4 border shadow-sm">
                <h5 class="fw-bold mb-3" style="color: var(--tkt-primary);">Profil & Keamanan Akun</h5>
                <form action="<?= base_url('customer/profile') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= esc($user['name']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email (Terverifikasi)</label>
                        <input type="email" value="<?= esc($user['email']) ?>" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor Telepon</label>
                        <input type="text" name="phone" value="<?= esc($user['phone'] ?? '') ?>" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ubah Password Baru (Opsional)</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100">Simpan Perubahan Profil</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="bg-white p-4 rounded-4 border shadow-sm">
                <h5 class="fw-bold mb-3" style="color: var(--tkt-primary);">Riwayat Aktivitas Akun</h5>
                <div class="table-responsive">
                    <table class="table table-sm small align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Aktivitas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $l): ?>
                                <tr>
                                    <td class="text-muted text-nowrap"><?= esc($l['created_at']) ?></td>
                                    <td><span class="badge bg-primary-subtle text-primary"><?= esc($l['activity']) ?></span></td>
                                    <td><?= esc($l['description']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
