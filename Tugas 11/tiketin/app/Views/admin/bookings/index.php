<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="stat-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h6 class="fw-bold mb-0" style="color: var(--tkt-primary);">Transaksi Pemesanan Tiket (Bookings)</h6>
        <form action="<?= base_url($routeBase . '/bookings') ?>" method="get" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <?php foreach (['Pending', 'Paid', 'Expired', 'Cancelled', 'Refunded'] as $st): ?>
                    <option value="<?= $st ?>" <?= (($selStatus ?? '') === $st) ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-tiketin btn-sm">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Pemesan</th>
                    <th>Acara</th>
                    <th class="text-center">Qty</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th>Waktu Booking</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <?php
                        $bg = match ($b['status']) {
                            'Paid'    => 'bg-success',
                            'Pending' => 'bg-warning text-dark',
                            'Expired' => 'bg-secondary',
                            default   => 'bg-danger',
                        };
                    ?>
                    <tr>
                        <td class="fw-bold font-monospace text-primary"><?= esc($b['booking_code']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($b['customer_name']) ?></div>
                            <div class="text-muted"><?= esc($b['customer_email']) ?></div>
                        </td>
                        <td><?= esc($b['event_name']) ?></td>
                        <td class="text-center fw-bold"><?= (int) $b['total_tickets'] ?></td>
                        <td class="fw-bold">Rp<?= number_format((float) $b['total_amount'], 0, ',', '.') ?></td>
                        <td><span class="badge <?= $bg ?>"><?= esc($b['status']) ?></span></td>
                        <td class="text-muted"><?= esc($b['booking_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
