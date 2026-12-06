<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('events') ?>">Acara</a></li>
            <li class="breadcrumb-item active"><?= esc($event['event_name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="bg-white rounded-4 border shadow-sm overflow-hidden mb-4">
                <img src="<?= base_url('uploads/posters/' . esc($event['poster'] ?: 'poster-default.svg')) ?>" class="w-100" style="max-height: 360px; object-fit: cover;" alt="<?= esc($event['event_name']) ?>">
                <div class="p-4">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">
                        <i class="bi <?= esc($event['category_icon'] ?: 'bi-tag') ?> me-1"></i><?= esc($event['category_name']) ?>
                    </span>
                    <h2 class="fw-bold mb-3" style="color: var(--tkt-primary);"><?= esc($event['event_name']) ?></h2>

                    <div class="row g-3 p-3 rounded-3 bg-light border mb-4 small">
                        <div class="col-sm-6">
                            <div class="text-muted">Tanggal & Waktu Pelaksanaan</div>
                            <div class="fw-bold text-dark mt-1">
                                <i class="bi bi-calendar3 text-primary me-1"></i><?= date('d F Y', strtotime($event['event_date'])) ?><br>
                                <i class="bi bi-clock text-primary me-1"></i><?= substr($event['start_time'], 0, 5) ?> – <?= substr($event['end_time'], 0, 5) ?> WIB
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Lokasi / Venue Acara</div>
                            <div class="fw-bold text-dark mt-1">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($event['venue']) ?>
                            </div>
                            <div class="text-muted mt-1"><?= esc($event['address']) ?></div>
                        </div>
                    </div>

                    <h6 class="fw-bold">Deskripsi Acara</h6>
                    <p class="text-secondary mb-3" style="line-height: 1.7;"><?= nl2br(esc($event['description'])) ?></p>

                    <div class="small text-muted border-top pt-3">
                        Penyelenggara Resmi: <strong class="text-dark"><?= esc($event['organizer_name']) ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="bg-white p-4 rounded-4 border shadow-sm sticky-top" style="top: 90px;">
                <h5 class="fw-bold mb-1" style="color: var(--tkt-primary);"><i class="bi bi-ticket-perforated-fill text-warning me-2"></i>Pilih Kategori Tiket</h5>
                <p class="small text-muted mb-3">Stok direservasi otomatis selama 15 menit saat booking dibuat.</p>

                <form action="<?= base_url('customer/bookings') ?>" method="post" id="bookingForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">

                    <?php foreach ($ticketCategories as $tc): ?>
                        <?php $avail = (int) $tc['available_qty']; ?>
                        <div class="p-3 rounded-3 border mb-3 <?= $avail === 0 ? 'bg-light opacity-75' : '' ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold text-dark"><?= esc($tc['ticket_name']) ?></div>
                                    <div class="fw-bold text-primary">Rp<?= number_format((float) $tc['price'], 0, ',', '.') ?></div>
                                    <small class="text-muted">
                                        Sisa Kuota: <strong><?= $avail ?></strong> / <?= (int) $tc['quota'] ?> &bull; Maks <?= (int) $tc['max_per_order'] ?>/order
                                    </small>
                                </div>
                                <div style="width: 92px;">
                                    <?php if ($avail > 0): ?>
                                        <input type="number"
                                               name="qty[<?= (int) $tc['id'] ?>]"
                                               class="form-control form-control-sm text-center fw-bold ticket-qty-input"
                                               min="0"
                                               max="<?= min($avail, (int) $tc['max_per_order']) ?>"
                                               value="0"
                                               data-price="<?= (float) $tc['price'] ?>">
                                    <?php else: ?>
                                        <span class="badge bg-danger w-100 py-2">Habis</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (session()->get('isLoggedIn')): ?>
                        <hr>
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Data Pemesan / Peserta Utama</h6>
                        <div class="mb-2">
                            <input type="text" name="customer_name" class="form-control form-control-sm" value="<?= esc(session()->get('user_name')) ?>" placeholder="Nama Lengkap Peserta" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-7">
                                <input type="email" name="customer_email" class="form-control form-control-sm" value="<?= esc(session()->get('user_email')) ?>" placeholder="Email Pengiriman E-Ticket" required>
                            </div>
                            <div class="col-5">
                                <input type="text" name="customer_phone" class="form-control form-control-sm" value="085731890809" placeholder="No. WhatsApp" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select form-select-sm">
                                <option value="QRIS">QRIS Instant (Otomatis)</option>
                                <option value="Virtual Account">Virtual Account BCA / Mandiri</option>
                                <option value="E-Wallet">E-Wallet (GoPay / OVO / DANA)</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="Manual Confirmation">Konfirmasi Manual Admin</option>
                            </select>
                        </div>

                        <div class="p-3 rounded-3 bg-light border mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Subtotal Tiket</span>
                                <span id="lblSubtotal" class="fw-semibold">Rp0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Biaya Layanan (Admin Fee)</span>
                                <span class="fw-semibold">Rp<?= number_format($adminFee, 0, ',', '.') ?></span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-1">
                                <span class="fw-bold text-dark">Total Pembayaran</span>
                                <span id="lblTotal" class="fw-bold fs-6 text-primary">Rp0</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-accent w-100 py-2 rounded-3 shadow-sm">
                            <i class="bi bi-shield-lock-fill me-1"></i> Buat Booking & Reservasi Tiket
                        </button>
                    <?php else: ?>
                        <div class="alert alert-info small mb-3">
                            Silakan login terlebih dahulu sebagai pelanggan untuk memesan tiket dan menerima E-Ticket QR Code.
                        </div>
                        <a href="<?= base_url('login') ?>" class="btn btn-tiketin w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Memesan Tiket
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.ticket-qty-input');
    const lblSub = document.getElementById('lblSubtotal');
    const lblTot = document.getElementById('lblTotal');
    const adminFee = <?= (float) $adminFee ?>;

    function recalc() {
        if (!lblSub || !lblTot) return;
        let sub = 0;
        let count = 0;
        inputs.forEach(inp => {
            const q = parseInt(inp.value || '0', 10);
            const p = parseFloat(inp.dataset.price || '0');
            if (q > 0) {
                sub += q * p;
                count += q;
            }
        });
        const total = count > 0 ? (sub + adminFee) : 0;
        lblSub.textContent = 'Rp' + sub.toLocaleString('id-ID');
        lblTot.textContent = 'Rp' + total.toLocaleString('id-ID');
    }

    inputs.forEach(inp => inp.addEventListener('input', recalc));
});
</script>
<?= $this->endSection() ?>
