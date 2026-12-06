<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="bg-white p-4 rounded-4 border shadow-sm">
                <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);"><i class="bi bi-funnel-fill me-1"></i>Filter & Pencarian</h6>
                <form action="<?= base_url('events') ?>" method="get">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Kunci</label>
                        <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-sm" placeholder="Nama acara / lokasi...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Acara</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ((int)($selectedCat ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                                    <?= esc($c['category_name']) ?> (<?= (int)$c['event_count'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Urutkan</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="upcoming" <?= ($selectedSort === 'upcoming') ? 'selected' : '' ?>>Jadwal Terdekat</option>
                            <option value="popular" <?= ($selectedSort === 'popular') ? 'selected' : '' ?>>Paling Populer</option>
                            <option value="price_low" <?= ($selectedSort === 'price_low') ? 'selected' : '' ?>>Harga Termurah</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-tiketin btn-sm w-100 mb-2">Terapkan Filter</button>
                    <a href="<?= base_url('events') ?>" class="btn btn-light btn-sm w-100 border">Reset</a>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0" style="color: var(--tkt-primary);">Daftar Acara Tersedia</h4>
                <span class="badge bg-white text-secondary border px-3 py-2"><?= count($events) ?> Acara Ditemukan</span>
            </div>

            <?php if (empty($events)): ?>
                <div class="bg-white p-5 rounded-4 border text-center">
                    <i class="bi bi-calendar-x display-5 text-muted"></i>
                    <h5 class="fw-bold mt-3">Tidak ada acara yang sesuai kriteria pencarian</h5>
                    <a href="<?= base_url('events') ?>" class="btn btn-tiketin btn-sm mt-2">Tampilkan Semua Acara</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($events as $ev): ?>
                        <div class="col-md-6">
                            <div class="card-event h-100 d-flex flex-column">
                                <div class="position-relative">
                                    <img src="<?= base_url('uploads/posters/' . esc($ev['poster'] ?: 'poster-default.svg')) ?>" alt="<?= esc($ev['event_name']) ?>">
                                    <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3"><?= esc($ev['category_name']) ?></span>
                                    <span class="badge <?= ((int)$ev['available_tickets'] > 0) ? 'bg-success' : 'bg-danger' ?> position-absolute top-0 end-0 m-3">
                                        <?= ((int)$ev['available_tickets'] > 0) ? 'Tersedia ' . (int)$ev['available_tickets'] : 'Habis' ?>
                                    </span>
                                </div>
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="small text-primary fw-semibold mb-1">
                                        <i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($ev['event_date'])) ?> &bull; <?= substr($ev['start_time'], 0, 5) ?> WIB
                                    </div>
                                    <h5 class="fw-bold mb-2"><?= esc($ev['event_name']) ?></h5>
                                    <div class="small text-muted mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($ev['venue']) ?></div>
                                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted d-block" style="font-size:11px;">Mulai dari</small>
                                            <strong style="color: var(--tkt-primary);">Rp<?= number_format((float)$ev['min_price'], 0, ',', '.') ?></strong>
                                        </div>
                                        <a href="<?= base_url('events/' . esc($ev['slug'])) ?>" class="btn btn-tiketin btn-sm px-3">Detail & Pesan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
