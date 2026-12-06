<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--tkt-primary);"><i class="bi bi-qr-code text-primary me-2"></i>E-Ticket Saya (My Tickets)</h3>
            <p class="small text-muted mb-0">Tunjukkan QR Code di pintu masuk acara atau unduh dokumen E-Ticket format PDF resmi</p>
        </div>
        <a href="<?= base_url('events') ?>" class="btn btn-tiketin btn-sm px-3">Jelajahi Acara Lain</a>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="bg-white p-5 rounded-4 border text-center shadow-sm">
            <i class="bi bi-ticket-perforated display-4 text-muted"></i>
            <h5 class="fw-bold mt-3">Belum Ada E-Ticket Diterbitkan</h5>
            <p class="text-muted small">E-Ticket otomatis muncul di halaman ini segera setelah pembayaran booking Anda berstatus Paid.</p>
            <a href="<?= base_url('events') ?>" class="btn btn-tiketin btn-sm">Cari Acara Sekarang</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($tickets as $t): ?>
                <div class="col-lg-6">
                    <div class="bg-white rounded-4 border shadow-sm overflow-hidden h-100">
                        <div class="p-3 px-4 d-flex justify-content-between align-items-center text-white" style="background: linear-gradient(90deg, #123B72, #2563EB);">
                            <div>
                                <span class="small opacity-75 d-block">NOMOR E-TICKET</span>
                                <strong class="font-monospace"><?= esc($t['ticket_code']) ?></strong>
                            </div>
                            <span class="badge <?= ($t['status'] === 'Valid') ? 'bg-warning text-dark' : 'bg-light text-secondary' ?> px-3 py-2 fw-bold">
                                <?= ($t['status'] === 'Valid') ? 'VALID • SIAP CHECK-IN' : strtoupper(esc($t['status'])) ?>
                            </span>
                        </div>
                        <div class="p-4">
                            <div class="row align-items-center g-3">
                                <div class="col-sm-7">
                                    <span class="badge bg-primary-subtle text-primary mb-2"><?= esc($t['ticket_name']) ?></span>
                                    <h5 class="fw-bold mb-2" style="color: var(--tkt-primary);"><?= esc($t['event_name']) ?></h5>
                                    <div class="small text-muted mb-1">
                                        <i class="bi bi-person-badge-fill text-primary me-1"></i>Peserta: <strong class="text-dark"><?= esc($t['attendee_name']) ?></strong>
                                    </div>
                                    <div class="small text-muted mb-1">
                                        <i class="bi bi-calendar3 text-primary me-1"></i><?= date('d M Y', strtotime($t['event_date'])) ?> &bull; <?= substr($t['start_time'], 0, 5) ?> WIB
                                    </div>
                                    <div class="small text-muted mb-2">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($t['venue']) ?>
                                    </div>
                                    <div class="small text-muted">Booking: <code><?= esc($t['booking_code']) ?></code></div>
                                    <?php if (! empty($t['checkin_time'])): ?>
                                        <div class="small text-success fw-semibold mt-1">
                                            <i class="bi bi-check-all me-1"></i>Check-in: <?= esc($t['checkin_time']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-sm-5 text-center border-start">
                                    <div class="mb-2"><?= $t['qr_svg'] ?></div>
                                    <div class="text-muted font-monospace text-truncate px-2" style="font-size: 10px;" title="<?= esc($t['qr_token']) ?>">
                                        <?= esc(substr($t['qr_token'], 0, 22)) ?>...
                                    </div>
                                </div>
                            </div>

                            <div class="border-top mt-3 pt-3 d-flex gap-2 justify-content-end">
                                <a href="<?= base_url('customer/tickets/' . esc($t['ticket_code']) . '/view') ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>Detail Boarding Pass
                                </a>
                                <a href="<?= base_url('customer/tickets/' . esc($t['ticket_code']) . '/pdf') ?>" class="btn btn-tiketin btn-sm">
                                    <i class="bi bi-file-earmark-pdf-fill me-1"></i>Unduh PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
