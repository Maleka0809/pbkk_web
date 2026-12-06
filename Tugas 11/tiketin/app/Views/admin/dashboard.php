<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Total Acara Aktif</div>
                    <div class="fs-3 fw-bold" style="color: var(--tkt-primary);"><?= (int) $metrics['total_events'] ?></div>
                    <small class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>Terpublikasi</small>
                </div>
                <div class="rounded-3 p-3 bg-primary-subtle text-primary"><i class="bi bi-calendar2-check fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Tiket Terjual</div>
                    <div class="fs-3 fw-bold text-primary"><?= number_format((int) $metrics['tickets_sold']) ?></div>
                    <small class="text-muted">Sisa Kuota: <?= number_format((int) $metrics['tickets_available']) ?></small>
                </div>
                <div class="rounded-3 p-3 bg-info-subtle text-info-emphasis"><i class="bi bi-ticket-perforated fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Pendapatan Terverifikasi</div>
                    <div class="fs-4 fw-bold text-success">Rp<?= number_format((float) $metrics['total_revenue'], 0, ',', '.') ?></div>
                    <small class="text-muted"><?= (int) $metrics['paid_bookings'] ?> / <?= (int) $metrics['total_bookings'] ?> Booking Paid</small>
                </div>
                <div class="rounded-3 p-3 bg-success-subtle text-success"><i class="bi bi-cash-stack fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Kehadiran Check-In QR</div>
                    <div class="fs-3 fw-bold text-warning-emphasis"><?= (int) $metrics['checked_in_count'] ?> <span class="fs-6 text-muted">/ <?= (int) $metrics['tickets_issued'] ?></span></div>
                    <small class="text-primary fw-semibold">Validasi Gate Real-Time</small>
                </div>
                <div class="rounded-3 p-3 bg-warning-subtle text-warning-emphasis"><i class="bi bi-qr-code-scan fs-4"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="stat-card p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);"><i class="bi bi-bar-chart-line-fill me-2 text-primary"></i>Grafik Penjualan Tiket per Acara</h6>
            <canvas id="salesChart" height="145"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="stat-card p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);"><i class="bi bi-qr-code-scan me-2 text-warning"></i>Aktivitas Check-In QR Terbaru</h6>
            <?php if (empty($recentCheckIns)): ?>
                <p class="small text-muted mb-0">Belum ada data pemindaian tiket.</p>
            <?php else: ?>
                <div class="list-group list-group-flush small">
                    <?php foreach ($recentCheckIns as $ci): ?>
                        <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-bold text-dark"><?= esc($ci['attendee_name']) ?> <span class="badge bg-light text-dark border font-monospace"><?= esc($ci['ticket_code']) ?></span></div>
                                <div class="text-muted"><?= esc($ci['event_name']) ?></div>
                            </div>
                            <span class="badge <?= ($ci['status'] === 'success') ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                <?= ($ci['status'] === 'success') ? 'Checked-In' : 'Rejected' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="stat-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0" style="color: var(--tkt-primary);">Transaksi Booking Terbaru</h6>
        <a href="<?= base_url($portalRole . '/bookings') ?>" class="btn btn-outline-primary btn-sm">Semua Transaksi &rarr;</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Acara</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBookings as $b): ?>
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
                        <td><?= esc($b['customer_name']) ?></td>
                        <td><?= esc($b['event_name']) ?></td>
                        <td><?= (int) $b['total_tickets'] ?></td>
                        <td class="fw-semibold">Rp<?= number_format((float) $b['total_amount'], 0, ',', '.') ?></td>
                        <td><span class="badge <?= $bg ?>"><?= esc($b['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const rawSales = <?= json_encode($metrics['sales_by_event']) ?>;
const labels = rawSales.map(r => r.event_name.length > 26 ? r.event_name.substring(0, 26) + '...' : r.event_name);
const values = rawSales.map(r => parseInt(r.tickets_sold, 10));

new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Tiket Terjual (Unit)',
            data: values,
            backgroundColor: ['#123B72', '#2563EB', '#F59E0B', '#0EA5E9', '#1D4ED8', '#64748B'],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
<?= $this->endSection() ?>
