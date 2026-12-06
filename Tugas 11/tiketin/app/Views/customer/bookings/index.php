<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--tkt-primary);">Riwayat Pemesanan Tiket</h3>
            <p class="small text-muted mb-0">Daftar seluruh transaksi booking beserta status pembayaran dan batas waktu</p>
        </div>
        <a href="<?= base_url('events') ?>" class="btn btn-tiketin btn-sm px-3">+ Pesan Tiket Baru</a>
    </div>

    <div class="bg-white rounded-4 border shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Nama Acara & Jadwal</th>
                        <th>Metode Bayar</th>
                        <th>Total Pembayaran</th>
                        <th>Batas Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat pemesanan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($bookings as $b): ?>
                        <?php
                            $badge = match ($b['status']) {
                                'Paid'    => 'bg-success',
                                'Pending' => 'bg-warning text-dark',
                                'Expired' => 'bg-secondary',
                                default   => 'bg-danger',
                            };
                        ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= esc($b['booking_code']) ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($b['event_name']) ?></div>
                                <span class="text-muted"><?= date('d M Y', strtotime($b['event_date'])) ?> &bull; <?= esc($b['venue']) ?></span>
                            </td>
                            <td><?= esc($b['payment_method'] ?? 'QRIS') ?></td>
                            <td class="fw-bold">Rp<?= number_format((float) $b['total_amount'], 0, ',', '.') ?></td>
                            <td><?= esc($b['expired_at']) ?></td>
                            <td><span class="badge <?= $badge ?>"><?= esc($b['status']) ?></span></td>
                            <td>
                                <a href="<?= base_url('customer/bookings/' . esc($b['booking_code'])) ?>" class="btn btn-tiketin btn-sm">
                                    <?= ($b['status'] === 'Pending') ? 'Bayar Sekarang' : 'Lihat Detail' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
