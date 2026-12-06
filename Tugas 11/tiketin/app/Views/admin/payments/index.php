<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="stat-card p-4">
    <h6 class="fw-bold mb-1" style="color: var(--tkt-primary);">Manajemen & Verifikasi Pembayaran</h6>
    <p class="small text-muted mb-3">Mendukung callback otomatis Webhook HMAC-SHA256 maupun verifikasi manual Admin / Organizer.</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ref Pembayaran</th>
                    <th>Kode Booking & Pelanggan</th>
                    <th>Acara</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th>Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <?php
                        $bg = match ($p['payment_status']) {
                            'Paid'    => 'bg-success',
                            'Pending' => 'bg-warning text-dark',
                            default   => 'bg-secondary',
                        };
                    ?>
                    <tr>
                        <td class="font-monospace fw-bold"><?= esc($p['payment_reference']) ?></td>
                        <td>
                            <div class="fw-semibold text-primary font-monospace"><?= esc($p['booking_code']) ?></div>
                            <div class="text-muted"><?= esc($p['customer_name']) ?></div>
                        </td>
                        <td><?= esc($p['event_name']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= esc($p['payment_method']) ?></span></td>
                        <td class="fw-bold">Rp<?= number_format((float) $p['amount'], 0, ',', '.') ?></td>
                        <td><span class="badge <?= $bg ?>"><?= esc($p['payment_status']) ?></span></td>
                        <td>
                            <?php if ($p['payment_status'] === 'Pending' && $p['booking_status'] === 'Pending'): ?>
                                <form action="<?= base_url($routeBase . '/payments/verify/' . esc($p['booking_code'])) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-success btn-sm fw-semibold">
                                        <i class="bi bi-check2-circle me-1"></i>Verifikasi Paid
                                    </button>
                                </form>
                            <?php elseif ($p['payment_status'] === 'Paid'): ?>
                                <span class="text-success small fw-semibold"><i class="bi bi-patch-check-fill me-1"></i>Lunas (<?= esc($p['paid_at']) ?>)</span>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
