<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-1" style="color: var(--tkt-primary);">Kategori Tiket, Harga, & Kuota Stok</h6>
            <p class="small text-muted mb-3">Rumus Stok Atomik (PRD 8.4): <code>Available = Quota - Reserved Qty - Sold Qty</code></p>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Acara & Kategori Tiket</th>
                            <th>Harga</th>
                            <th class="text-center">Quota</th>
                            <th class="text-center">Reserved</th>
                            <th class="text-center">Sold</th>
                            <th class="text-center">Available</th>
                            <th>Status</th>
                            <?php if ($routeBase === 'admin'): ?><th>Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ticketCategories as $tc): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($tc['ticket_name']) ?></div>
                                    <div class="text-muted" style="font-size:11.5px;"><?= esc($tc['event_name']) ?></div>
                                </td>
                                <td class="fw-semibold text-nowrap">Rp<?= number_format((float) $tc['price'], 0, ',', '.') ?></td>
                                <td class="text-center"><?= (int) $tc['quota'] ?></td>
                                <td class="text-center text-warning-emphasis fw-semibold"><?= (int) $tc['reserved_qty'] ?></td>
                                <td class="text-center text-primary fw-semibold"><?= (int) $tc['sold_qty'] ?></td>
                                <td class="text-center">
                                    <span class="badge <?= ((int)$tc['available_qty'] > 0) ? 'bg-success' : 'bg-danger' ?>">
                                        <?= (int) $tc['available_qty'] ?>
                                    </span>
                                </td>
                                <td><span class="badge <?= ($tc['status'] === 'active') ? 'bg-primary-subtle text-primary' : 'bg-secondary' ?>"><?= esc($tc['status']) ?></span></td>
                                <?php if ($routeBase === 'admin'): ?>
                                    <td>
                                        <form action="<?= base_url('admin/ticket-categories/' . $tc['id'] . '/toggle') ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-outline-secondary btn-sm">Toggle</button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);">Tambah Kategori Tiket (FR-018..022)</h6>
            <form action="<?= base_url($routeBase . '/ticket-categories') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Pilih Acara</label>
                    <select name="event_id" class="form-select form-select-sm" required>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= $ev['id'] ?>"><?= esc($ev['event_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Kategori Tiket</label>
                    <input type="text" name="ticket_name" class="form-control form-control-sm" placeholder="Early Bird / Regular / VIP" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <label class="form-label small fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control form-control-sm" value="150000" required>
                    </div>
                    <div class="col-5">
                        <label class="form-label small fw-semibold">Kuota Stok</label>
                        <input type="number" name="quota" class="form-control form-control-sm" value="100" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Maksimal Pembelian per Order</label>
                    <input type="number" name="max_per_order" class="form-control form-control-sm" value="4" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Mulai Penjualan</label>
                    <input type="datetime-local" name="sale_start" value="<?= date('Y-m-d\T00:00') ?>" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Akhir Penjualan</label>
                    <input type="datetime-local" name="sale_end" value="<?= date('Y-m-d\T23:59', strtotime('+30 days')) ?>" class="form-control form-control-sm" required>
                </div>
                <button type="submit" class="btn btn-tiketin btn-sm w-100 py-2">Simpan Kategori Tiket</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
