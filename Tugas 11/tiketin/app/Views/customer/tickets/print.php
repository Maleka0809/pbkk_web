<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-white rounded-4 border shadow overflow-hidden">
                <div class="p-4 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #123B72 0%, #2563EB 100%);">
                    <div>
                        <span class="badge bg-warning text-dark fw-bold mb-1">OFFICIAL E-TICKET BOARDING PASS</span>
                        <h4 class="fw-bold mb-0"><?= esc($ticket['event_name']) ?></h4>
                    </div>
                    <div class="text-end">
                        <div class="small opacity-75">Status Validasi</div>
                        <span class="badge bg-light text-dark fs-6"><?= esc($ticket['status']) ?></span>
                    </div>
                </div>

                <div class="p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-md-7">
                            <div class="row g-3 small">
                                <div class="col-6">
                                    <div class="text-muted">Kode Tiket</div>
                                    <div class="fw-bold fs-6 font-monospace text-primary"><?= esc($ticket['ticket_code']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Kode Booking</div>
                                    <div class="fw-bold font-monospace"><?= esc($ticket['booking_code']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Nama Peserta</div>
                                    <div class="fw-bold text-dark"><?= esc($ticket['attendee_name']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Kategori Tiket</div>
                                    <div class="fw-bold text-dark"><?= esc($ticket['ticket_name']) ?></div>
                                </div>
                                <div class="col-12">
                                    <div class="text-muted">Jadwal Pelaksanaan</div>
                                    <div class="fw-bold text-dark"><?= date('d F Y', strtotime($ticket['event_date'])) ?> &bull; <?= substr($ticket['start_time'], 0, 5) ?> - <?= substr($ticket['end_time'], 0, 5) ?> WIB</div>
                                </div>
                                <div class="col-12">
                                    <div class="text-muted">Lokasi Venue</div>
                                    <div class="fw-bold text-dark"><?= esc($ticket['venue']) ?></div>
                                    <div class="text-muted"><?= esc($ticket['address']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 text-center border-start">
                            <?= $ticket['qr_svg'] ?>
                            <div class="small fw-semibold text-dark mt-2">Pindai QR di Gate Check-In</div>
                            <div class="font-monospace text-muted mt-1" style="font-size: 10px; word-break: break-all;">
                                <?= esc($ticket['qr_token']) ?>
                            </div>
                        </div>
                    </div>

                    <div class="border-top mt-4 pt-3 d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('customer/tickets') ?>" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke E-Ticket Saya</a>
                        <div class="d-flex gap-2">
                            <button onclick="window.print()" class="btn btn-outline-primary btn-sm"><i class="bi bi-printer me-1"></i>Cetak</button>
                            <a href="<?= base_url('customer/tickets/' . esc($ticket['ticket_code']) . '/pdf') ?>" class="btn btn-tiketin btn-sm">
                                <i class="bi bi-download me-1"></i>Download PDF Resmi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
