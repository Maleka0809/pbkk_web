<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);">Parameter Bisnis Sistem (PRD 11 & 17)</h6>
            <div class="mb-2 small">
                <span class="text-muted d-block">Biaya Admin Default</span>
                <strong>Rp<?= number_format((float) env('tiketin.adminFee', 5000), 0, ',', '.') ?> / Transaksi</strong>
            </div>
            <div class="mb-2 small">
                <span class="text-muted d-block">Batas Waktu Pembayaran Booking</span>
                <strong><?= (int) env('tiketin.bookingExpiryMinutes', 15) ?> Menit (Auto-Expire)</strong>
            </div>
            <div class="mb-2 small">
                <span class="text-muted d-block">Proteksi Keamanan Aktif</span>
                <span class="badge bg-success me-1">CSRF Token</span>
                <span class="badge bg-primary me-1">Bcrypt Hash</span>
                <span class="badge bg-dark">HMAC Webhook</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);">Audit Trail Aktivitas Pengguna & Transaksi (NFR-015)</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Kode Aktivitas</th>
                            <th>Deskripsi Audit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $l): ?>
                            <tr>
                                <td class="text-nowrap text-muted"><?= esc($l['created_at']) ?></td>
                                <td><?= esc($l['user_name'] ?? 'System/Webhook') ?></td>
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

<?= $this->endSection() ?>
