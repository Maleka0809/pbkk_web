<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="stat-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <form action="<?= base_url($routeBase . '/events') ?>" method="get" class="d-flex gap-2">
            <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-sm" placeholder="Cari acara atau lokasi...">
            <button class="btn btn-outline-primary btn-sm">Cari</button>
        </form>
        <a href="<?= base_url($routeBase . '/events/create') ?>" class="btn btn-tiketin btn-sm px-3">
            <i class="bi bi-plus-circle me-1"></i>Tambah Acara Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Poster & Nama Acara</th>
                    <th>Kategori & Organizer</th>
                    <th>Jadwal & Lokasi</th>
                    <th class="text-center">Kuota / Terjual</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= base_url('uploads/posters/' . esc($ev['poster'] ?: 'poster-default.svg')) ?>" width="68" height="44" class="rounded object-fit-cover border" alt="Poster">
                                <div>
                                    <div class="fw-bold text-dark"><?= esc($ev['event_name']) ?></div>
                                    <a href="<?= base_url('events/' . esc($ev['slug'])) ?>" target="_blank" class="text-decoration-none" style="font-size:11px;">Lihat Halaman Publik &nearr;</a>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary"><?= esc($ev['category_name']) ?></span>
                            <div class="text-muted mt-1"><?= esc($ev['organizer_name']) ?></div>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= date('d M Y', strtotime($ev['event_date'])) ?></div>
                            <div class="text-muted"><?= esc($ev['venue']) ?></div>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold text-success"><?= (int) $ev['total_sold'] ?></span> / <?= (int) $ev['total_quota'] ?>
                            <?php if ((int)$ev['total_reserved'] > 0): ?>
                                <div class="text-warning-emphasis" style="font-size:11px;">Reserved: <?= (int)$ev['total_reserved'] ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= ($ev['status'] === 'published') ? 'bg-success' : 'bg-secondary' ?>">
                                <?= esc($ev['status']) ?>
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <a href="<?= base_url($routeBase . '/events/' . $ev['id'] . '/edit') ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                            <?php if ($routeBase === 'admin'): ?>
                                <form action="<?= base_url('admin/events/' . $ev['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Arsipkan acara ini?');">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-outline-danger btn-sm">Arsip</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
