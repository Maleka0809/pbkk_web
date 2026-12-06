<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = ($event !== null);
    $action = $isEdit ? base_url($routeBase . '/events/' . $event['id'] . '/update') : base_url($routeBase . '/events');
?>

<div class="stat-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
        <h6 class="fw-bold mb-0" style="color: var(--tkt-primary);">
            <?= $isEdit ? 'Edit Informasi Acara' : 'Formulir Tambah Acara Baru (FR-008 s.d. FR-015)' ?>
        </h6>
        <a href="<?= base_url($routeBase . '/events') ?>" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Nama Acara</label>
                <input type="text" name="event_name" value="<?= esc(old('event_name', $event['event_name'] ?? '')) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori Acara</label>
                <select name="category_id" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ((int)($event['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                            <?= esc($c['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Acara</label>
                <input type="date" name="event_date" value="<?= esc(old('event_date', $event['event_date'] ?? date('Y-m-d', strtotime('+14 days')))) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jam Mulai</label>
                <input type="time" name="start_time" value="<?= esc(substr($event['start_time'] ?? '09:00', 0, 5)) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jam Selesai</label>
                <input type="time" name="end_time" value="<?= esc(substr($event['end_time'] ?? '16:00', 0, 5)) ?>" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Gedung / Venue</label>
                <input type="text" name="venue" value="<?= esc(old('venue', $event['venue'] ?? '')) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Alamat Lengkap Lokasi</label>
                <input type="text" name="address" value="<?= esc(old('address', $event['address'] ?? '')) ?>" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi Lengkap Acara</label>
                <textarea name="description" rows="4" class="form-control"><?= esc(old('description', $event['description'] ?? '')) ?></textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Unggah Poster Acara (JPG/PNG/WEBP/SVG, maks 3MB)</label>
                <input type="file" name="poster" class="form-control form-control-sm" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Publikasi</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="published" <?= (($event['status'] ?? 'published') === 'published') ? 'selected' : '' ?>>Published (Tayang)</option>
                    <option value="draft" <?= (($event['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option>
                    <option value="archived" <?= (($event['status'] ?? '') === 'archived') ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <?php if ($routeBase === 'admin'): ?>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Penyelenggara (Organizer)</label>
                    <select name="organizer_id" class="form-select form-select-sm">
                        <?php foreach ($organizers as $org): ?>
                            <option value="<?= $org['id'] ?>" <?= ((int)($event['organizer_id'] ?? 0) === (int)$org['id']) ? 'selected' : '' ?>>
                                <?= esc($org['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <?php if (! $isEdit): ?>
                <div class="col-12 mt-3">
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="fw-bold small mb-2 text-primary">Opsional: Buat Kategori Tiket Pertama Sekaligus</div>
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input type="text" name="init_ticket_name" class="form-control form-control-sm" placeholder="Nama Tiket (misal: Regular Pass)">
                            </div>
                            <div class="col-md-4">
                                <input type="number" name="init_ticket_price" class="form-control form-control-sm" placeholder="Harga Tiket (Rp)">
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="init_ticket_quota" class="form-control form-control-sm" placeholder="Kuota Stok">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 pt-3 border-top text-end">
            <button type="submit" class="btn btn-tiketin px-4"><?= $isEdit ? 'Simpan Perubahan Acara' : 'Publikasikan Acara' ?></button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
