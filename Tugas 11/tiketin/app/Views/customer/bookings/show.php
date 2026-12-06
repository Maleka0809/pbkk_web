<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4 gap-2">
                    <div>
                        <span class="small text-muted d-block">KODE BOOKING RESMI</span>
                        <h4 class="fw-bold mb-0" style="color: var(--tkt-primary);"><?= esc($booking['booking_code']) ?></h4>
                    </div>
                    <?php
                        $badge = match ($booking['status']) {
                            'Paid'    => 'bg-success',
                            'Pending' => 'bg-warning text-dark',
                            'Expired' => 'bg-secondary',
                            default   => 'bg-danger',
                        };
                    ?>
                    <span class="badge <?= $badge ?> fs-6 px-3 py-2"><?= esc($booking['status']) ?></span>
                </div>

                <div class="row g-3 mb-4 small">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1"><?= esc($booking['event_name']) ?></div>
                            <div class="text-muted"><i class="bi bi-calendar3 me-1"></i><?= date('d F Y', strtotime($booking['event_date'])) ?> (<?= substr($booking['start_time'], 0, 5) ?> WIB)</div>
                            <div class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($booking['venue']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">Informasi Pemesan</div>
                            <div class="text-muted">Nama: <strong><?= esc($booking['customer_name']) ?></strong></div>
                            <div class="text-muted">Email: <?= esc($booking['customer_email']) ?></div>
                            <div class="text-muted">Batas Bayar: <strong class="text-danger"><?= esc($booking['expired_at']) ?></strong></div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mb-2">Rincian Item Tiket & Tagihan (PRD 11.1)</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered small align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kategori Tiket</th>
                                <th class="text-end">Harga Snapshot</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($it['ticket_name']) ?></td>
                                    <td class="text-end">Rp<?= number_format((float) $it['unit_price'], 0, ',', '.') ?></td>
                                    <td class="text-center"><?= (int) $it['quantity'] ?></td>
                                    <td class="text-end fw-semibold">Rp<?= number_format((float) $it['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="3" class="text-end text-muted">Biaya Layanan (Admin Fee)</td>
                                <td class="text-end">Rp<?= number_format((float) $booking['admin_fee'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-muted">Diskon</td>
                                <td class="text-end">-Rp<?= number_format((float) $booking['discount'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="table-primary">
                                <td colspan="3" class="text-end fw-bold">Total Pembayaran</td>
                                <td class="text-end fw-bold fs-6">Rp<?= number_format((float) $booking['total_amount'], 0, ',', '.') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php if ($booking['status'] === 'Pending'): ?>
                    <div class="p-4 rounded-4 border border-warning bg-warning-subtle mb-3">
                        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-credit-card-2-front-fill me-1"></i>Selesaikan Pembayaran</h6>
                        <p class="small text-muted mb-3">Pilih kanal pembayaran untuk memverifikasi tagihan dan menerbitkan E-Ticket QR Code secara otomatis.</p>
                        <form action="<?= base_url('customer/payments') ?>" method="post" class="row g-2 align-items-end">
                            <?= csrf_field() ?>
                            <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select form-select-sm">
                                    <option value="QRIS" <?= (($payment['payment_method'] ?? '') === 'QRIS') ? 'selected' : '' ?>>QRIS Instant Sandbox</option>
                                    <option value="Virtual Account" <?= (($payment['payment_method'] ?? '') === 'Virtual Account') ? 'selected' : '' ?>>Virtual Account Bank</option>
                                    <option value="E-Wallet" <?= (($payment['payment_method'] ?? '') === 'E-Wallet') ? 'selected' : '' ?>>E-Wallet (GoPay / OVO)</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="Manual Confirmation">Konfirmasi Manual Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-tiketin btn-sm w-100 py-2">
                                    <i class="bi bi-check2-circle me-1"></i> Bayar Sekarang & Terbitkan E-Ticket
                                </button>
                            </div>
                        </form>
                    </div>

                    <form action="<?= base_url('customer/bookings/' . esc($booking['booking_code']) . '/cancel') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan Booking & Lepas Kuota</button>
                    </form>
                <?php elseif ($booking['status'] === 'Paid'): ?>
                    <div class="alert alert-success d-flex justify-content-between align-items-center mb-0">
                        <div>
                            <strong>Pembayaran Lunas Terverifikasi!</strong><br>
                            <small>Ref: <?= esc($payment['payment_reference'] ?? '-') ?> &bull; Waktu Bayar: <?= esc($payment['paid_at'] ?? '-') ?></small>
                        </div>
                        <a href="<?= base_url('customer/tickets') ?>" class="btn btn-success btn-sm fw-bold px-3">
                            <i class="bi bi-qr-code me-1"></i> Buka E-Ticket & QR
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
