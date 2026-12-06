<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="stat-card p-4">
    <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);">Daftar E-Ticket & Status Validasi QR Code</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Tiket</th>
                    <th>Peserta</th>
                    <th>Acara & Kategori</th>
                    <th>Kode Booking</th>
                    <th>Status Validasi</th>
                    <th>Waktu Check-In</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td class="fw-bold font-monospace text-primary"><?= esc($t['ticket_code']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($t['attendee_name']) ?></div>
                            <div class="text-muted"><?= esc($t['attendee_email']) ?></div>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($t['event_name']) ?></div>
                            <span class="badge bg-light text-dark border"><?= esc($t['ticket_name']) ?></span>
                        </td>
                        <td class="font-monospace"><?= esc($t['booking_code']) ?></td>
                        <td>
                            <span class="badge <?= ($t['status'] === 'Valid') ? 'bg-success' : (($t['status'] === 'Used') ? 'bg-primary' : 'bg-danger') ?>">
                                <?= esc($t['status']) ?>
                            </span>
                        </td>
                        <td><?= esc($t['checkin_time'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
