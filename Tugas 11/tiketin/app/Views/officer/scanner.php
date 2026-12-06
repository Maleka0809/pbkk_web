<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<?php
    $scanPostUrl = match ($portalRole) {
        'admin'     => base_url('admin/check-in/scan'),
        'organizer' => base_url('organizer/check-in/scan'),
        default     => base_url('officer/scan'),
    };
?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="stat-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: var(--tkt-primary);">
                    <i class="bi bi-qr-code-scan text-warning me-2"></i>Pemindai QR Code Check-In
                </h6>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Atomic Lock Aktif</span>
            </div>

            <!-- Visual Scanner Viewport -->
            <div class="rounded-4 p-4 mb-3 text-center text-white position-relative overflow-hidden" style="background: radial-gradient(circle, #1E3A8A 0%, #0F172A 100%); border: 2px solid #2563EB;">
                <i class="bi bi-qr-code-scan display-3 text-warning mb-2 d-block"></i>
                <div class="fw-bold small">GATE SCANNER READY</div>
                <div class="text-white-50" style="font-size: 11.5px;">Arahkan scanner barcode/QR atau masukkan QR Token unik di bawah</div>
            </div>

            <form action="<?= $scanPostUrl ?>" method="post" id="qrScanForm">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Filter Pos Acara (Opsional)</label>
                    <select name="event_id" class="form-select form-select-sm">
                        <option value="">-- Semua Acara yang Ditugaskan --</option>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= $ev['id'] ?>" <?= ((int)($selectedEvent ?? 0) === (int)$ev['id']) ? 'selected' : '' ?>>
                                <?= esc($ev['event_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">QR Security Token / Kode E-Ticket</label>
                    <input type="text" id="qrInput" name="qr_input" class="form-control font-monospace" placeholder="Tempel qr_token atau ETK-xxxx..." autofocus required>
                </div>

                <button type="submit" class="btn btn-tiketin w-100 py-2 mb-3">
                    <i class="bi bi-shield-check me-1"></i> Validasi & Catat Check-In Sekarang
                </button>
            </form>

            <?php if (! empty($scanResult)): ?>
                <div class="p-3 rounded-3 border <?= $scanResult['valid'] ? 'bg-success-subtle border-success text-success-emphasis' : 'bg-danger-subtle border-danger text-danger-emphasis' ?>">
                    <div class="fw-bold mb-1">
                        <i class="bi <?= $scanResult['valid'] ? 'bi-check-circle-fill' : 'bi-x-octagon-fill' ?> me-1"></i>
                        <?= esc($scanResult['code']) ?>
                    </div>
                    <div class="small"><?= esc($scanResult['message']) ?></div>
                    <?php if (! empty($scanResult['ticket'])): ?>
                        <hr class="my-2">
                        <div class="small">
                            <strong>Peserta:</strong> <?= esc($scanResult['ticket']['attendee_name']) ?><br>
                            <strong>Acara:</strong> <?= esc($scanResult['ticket']['event_name']) ?> (<?= esc($scanResult['ticket']['ticket_name']) ?>)
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="mt-3 pt-3 border-top">
                <div class="small fw-bold text-muted mb-2">Simulasi Cepat Pemindaian QR Tiket:</div>
                <div class="d-flex flex-wrap gap-1">
                    <?php foreach ($sampleTickets as $st): ?>
                        <button type="button"
                                class="btn btn-sm <?= ($st['status'] === 'Valid') ? 'btn-outline-success' : 'btn-outline-secondary' ?> quick-qr"
                                data-token="<?= esc($st['qr_token']) ?>">
                            <?= esc($st['ticket_code']) ?> (<?= esc($st['status']) ?>)
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);">Log Riwayat Validasi & Kehadiran Check-In Real-Time</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu Check-In</th>
                            <th>Kode Tiket & Peserta</th>
                            <th>Acara & Kategori</th>
                            <th>Petugas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentScans as $s): ?>
                            <tr>
                                <td class="text-nowrap text-muted"><?= esc($s['checkin_time']) ?></td>
                                <td>
                                    <div class="fw-bold font-monospace text-primary"><?= esc($s['ticket_code']) ?></div>
                                    <div><?= esc($s['attendee_name']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= esc($s['event_name']) ?></div>
                                    <span class="text-muted"><?= esc($s['ticket_name']) ?></span>
                                </td>
                                <td><?= esc($s['officer_name'] ?? '-') ?></td>
                                <td>
                                    <span class="badge <?= ($s['status'] === 'success') ? 'bg-success' : 'bg-danger' ?>">
                                        <?= ($s['status'] === 'success') ? 'VALID • MASUK' : 'DITOLAK (DUPLIKAT)' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.quick-qr').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('qrInput').value = btn.dataset.token;
    });
});
</script>
<?= $this->endSection() ?>
