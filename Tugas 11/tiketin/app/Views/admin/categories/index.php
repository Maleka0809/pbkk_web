<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);">Master Kategori Acara</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ikon & Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Acara Aktif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td class="fw-bold text-nowrap"><i class="bi <?= esc($c['icon']) ?> text-primary me-2"></i><?= esc($c['category_name']) ?></td>
                                <td class="text-muted"><?= esc($c['description']) ?></td>
                                <td class="text-center"><span class="badge bg-primary"><?= (int) $c['event_count'] ?></span></td>
                                <td>
                                    <form action="<?= base_url('admin/categories/' . $c['id'] . '/delete') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);">Tambah Kategori Baru</h6>
            <form action="<?= base_url('admin/categories') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="category_name" class="form-control form-control-sm" placeholder="Misal: Turnamen E-Sports" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Bootstrap Icon Class</label>
                    <input type="text" name="icon" value="bi-calendar-event" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control form-control-sm"></textarea>
                </div>
                <button type="submit" class="btn btn-tiketin btn-sm w-100">Simpan Kategori</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
