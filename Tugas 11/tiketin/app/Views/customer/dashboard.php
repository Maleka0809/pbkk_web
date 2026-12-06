<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--tkt-primary);">Halo, <?= esc(session()->get('user_name')) ?>!</h3>
            <p class="text-muted small mb-0">Kelola transaksi pemesanan tiket dan unduh E-Ticket QR Code Anda</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('events') ?>" class="btn btn-tiketin btn-sm px-3"><i class="bi bi-search me-1"></i>Cari Acara Baru</a>
            <a href="<?= base_url('customer/tickets') ?>" class="btn btn-accent btn-sm px-3"><i class="bi bi-qr-code me-1"></i>E-Ticket Saya</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="bg-white p-4 rounded-4 border shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Total Pemesanan</div>
                    <div class="fs-3 fw-bold" style="color: var(--tkt-primary);"><?= (int) $totalBookings ?></div>
                </div>
                <i class="bi bi-receipt fs-1 text-primary opacity-50"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white p-4 rounded-4 border shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Transaksi Lunas (Paid)</div>
                    <div class="fs-3 fw-bold text-success"><?= (int) $paidBookings ?></div>
                </div>
                <i class="bi bi-check2-circle fs-1 text-success opacity-50"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white p-4 rounded-4 border shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">E-Ticket Aktif (Valid)</div>
                    <div class="fs-3 fw-bold text-warning-emphasis"><?= (int) $validTickets ?></div>
                </div>
                <i class="bi bi-ticket-perforated fs-1 text-warning opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-4 border shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0" style="color: var(--tkt-primary);">Transaksi Booking Terbaru</h5>
            <a href="<?= base_url('customer/bookings') ?>" class="small fw-semibold text-decoration-none">Lihat Semua &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Acara</th>
                        <th>Jumlah</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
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
                            <td class="fw-bold"><?= esc($b['booking_code']) ?></td>
                            <td><?= esc($b['event_name']) ?></td>
                            <td><?= (int) $b['total_tickets'] ?> Tiket</td>
                            <td class="fw-semibold">Rp<?= number_format((float) $b['total_amount'], 0, ',', '.') ?></td>
                            <td><span class="badge <?= $badge ?>"><?= esc($b['status']) ?></span></td>
                            <td>
                                <a href="<?= base_url('customer/bookings/' . esc($b['booking_code'])) ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
