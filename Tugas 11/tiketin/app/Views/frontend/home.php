<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="hero-tiketin">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-lightning-charge-fill me-1"></i>E-TICKET INSTAN & QR CODE TERVERIFIKASI
                </span>
                <h1 class="display-5 fw-extrabold mb-3" style="font-weight: 800; line-height: 1.18;">
                    Pesan Tiket Seminar, Konser, & Festival Lebih Cepat Tanpa Antre
                </h1>
                <p class="lead text-white-50 mb-4">
                    Platform pemesanan dan manajemen acara terpadu dengan reservasi kuota real-time, pembayaran multi-kanal, serta penerbitan E-Ticket QR Code otomatis.
                </p>

                <form action="<?= base_url('events') ?>" method="get" class="bg-white p-2 rounded-4 shadow-lg d-flex flex-column flex-sm-row gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Cari konser, seminar AI, workshop CI4, atau lokasi...">
                    </div>
                    <button type="submit" class="btn btn-accent px-4 py-2 rounded-3 flex-shrink-0">
                        Cari Acara
                    </button>
                </form>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="p-4 rounded-4 border border-light border-opacity-25" style="background: rgba(255,255,255,0.09); backdrop-filter: blur(8px);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-warning"><i class="bi bi-shield-check me-1"></i>Keunggulan Sistem TIKETIN</span>
                        <span class="badge bg-light text-dark">PRD v1.0</span>
                    </div>
                    <div class="row g-3 text-start small">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="fs-4 fw-bold text-white">100%</div>
                                <div class="text-white-50">Akurasi Stok Atomik</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="fs-4 fw-bold text-warning">&lt; 3 dtk</div>
                                <div class="text-white-50">Validasi QR Check-In</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="fs-4 fw-bold text-white">4 Role</div>
                                <div class="text-white-50">RBAC Multi-Portal</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="fs-4 fw-bold text-warning">PDF + QR</div>
                                <div class="text-white-50">E-Ticket Siap Unduh</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: var(--tkt-primary);">Kategori Acara Pilihan</h4>
            <p class="text-muted small mb-0">Temukan kegiatan sesuai minat akademik, hiburan, maupun komunitas Anda</p>
        </div>
        <a href="<?= base_url('events') ?>" class="btn btn-outline-primary btn-sm fw-semibold">Semua Kategori &rarr;</a>
    </div>

    <div class="row g-3 mb-5">
        <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= base_url('events?category=' . $cat['id']) ?>" class="text-decoration-none">
                    <div class="bg-white p-3 rounded-4 border text-center h-100 shadow-sm card-event">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px; background:#EFF6FF; color: var(--tkt-secondary);">
                            <i class="bi <?= esc($cat['icon']) ?> fs-4"></i>
                        </div>
                        <div class="fw-bold text-dark small"><?= esc($cat['category_name']) ?></div>
                        <span class="badge bg-light text-secondary border mt-1"><?= (int) $cat['event_count'] ?> Acara</span>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-1">TRENDING SEKARANG</span>
            <h4 class="fw-bold mb-0" style="color: var(--tkt-primary);">Acara Terpopuler & Mendatang</h4>
        </div>
        <a href="<?= base_url('events') ?>" class="btn btn-tiketin btn-sm px-3">Jelajahi Semua Acara</a>
    </div>

    <div class="row g-4">
        <?php foreach ($upcomingEvents as $ev): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card-event h-100 d-flex flex-column">
                    <div class="position-relative">
                        <img src="<?= base_url('uploads/posters/' . esc($ev['poster'] ?: 'poster-default.svg')) ?>" alt="<?= esc($ev['event_name']) ?>">
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 px-3 py-2">
                            <i class="bi <?= esc($ev['category_icon'] ?: 'bi-tag') ?> text-warning me-1"></i><?= esc($ev['category_name']) ?>
                        </span>
                        <span class="badge <?= ((int)$ev['available_tickets'] > 0) ? 'bg-success' : 'bg-danger' ?> position-absolute top-0 end-0 m-3 px-2 py-1">
                            <?= ((int)$ev['available_tickets'] > 0) ? 'Sisa ' . (int)$ev['available_tickets'] . ' Tiket' : 'Sold Out' ?>
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="small text-primary fw-semibold mb-1">
                            <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($ev['event_date'])) ?> &bull; <?= substr($ev['start_time'], 0, 5) ?> WIB
                        </div>
                        <h5 class="fw-bold text-dark mb-2"><?= esc($ev['event_name']) ?></h5>
                        <p class="small text-muted mb-3">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($ev['venue']) ?>
                        </p>
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted" style="font-size: 11px;">Mulai dari</div>
                                <div class="fw-bold fs-6" style="color: var(--tkt-primary);">
                                    Rp<?= number_format((float) $ev['min_price'], 0, ',', '.') ?>
                                </div>
                            </div>
                            <a href="<?= base_url('events/' . esc($ev['slug'])) ?>" class="btn btn-tiketin btn-sm px-3 rounded-3">
                                Pilih Tiket <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->endSection() ?>
