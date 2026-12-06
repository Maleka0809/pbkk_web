<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="stat-card p-4">
            <form action="<?= base_url('admin/users') ?>" method="get" class="row g-2 mb-3">
                <div class="col-sm-6">
                    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-sm" placeholder="Cari nama atau email pengguna...">
                </div>
                <div class="col-sm-4">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">Semua Role</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= esc($r['role_name']) ?>" <?= (($selRole ?? '') === $r['role_name']) ? 'selected' : '' ?>><?= esc($r['display_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <button class="btn btn-tiketin btn-sm w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama & Email</th>
                            <th>Role Akses</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($u['name']) ?></div>
                                    <div class="text-muted"><?= esc($u['email']) ?></div>
                                </td>
                                <td><span class="badge bg-primary-subtle text-primary border"><?= esc($u['role_label']) ?></span></td>
                                <td><?= esc($u['phone'] ?? '-') ?></td>
                                <td>
                                    <span class="badge <?= ($u['status'] === 'active') ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= esc($u['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ((int)$u['id'] !== (int)session()->get('user_id')): ?>
                                        <form action="<?= base_url('admin/users/' . $u['id'] . '/toggle') ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-outline-secondary btn-sm">
                                                <?= ($u['status'] === 'active') ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">Akun Aktif Anda</span>
                                    <?php endif; ?>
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
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);"><i class="bi bi-person-plus-fill me-1"></i>Tambah Akun Pengguna / Staff</h6>
            <form action="<?= base_url('admin/users') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Telepon</label>
                    <input type="text" name="phone" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Role Hak Akses (RBAC)</label>
                    <select name="role_id" class="form-select form-select-sm" required>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int)$r['id'] ?>"><?= esc($r['display_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Awal</label>
                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Min. 8 karakter" required>
                </div>
                <button type="submit" class="btn btn-tiketin btn-sm w-100 py-2">Simpan Pengguna Baru</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
