<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="stat-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 border-bottom pb-3">
        <form action="<?= base_url($routeBase . '/reports') ?>" method="get" class="d-flex flex-wrap align-items-center gap-2">
            <label class="small fw-bold text-muted me-1">Jenis Laporan (PRD 4.8):</label>
            <select name="type" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="revenue_by_event" <?= ($reportType === 'revenue_by_event') ? 'selected' : '' ?>>FR-064 • Pendapatan per Acara</option>
                <option value="sales_by_category" <?= ($reportType === 'sales_by_category') ? 'selected' : '' ?>>FR-062/065 • Penjualan per Kategori Tiket</option>
                <option value="payments" <?= ($reportType === 'payments') ? 'selected' : '' ?>>FR-063 • Transaksi Pembayaran</option>
                <option value="attendance" <?= ($reportType === 'attendance') ? 'selected' : '' ?>>FR-066/067 • Daftar Peserta & Kehadiran</option>
                <option value="events" <?= ($reportType === 'events') ? 'selected' : '' ?>>FR-061 • Daftar Master Acara</option>
            </select>
        </form>

        <div class="d-flex gap-2">
            <a href="<?= base_url($routeBase . '/reports/pdf?type=' . esc($reportType)) ?>" class="btn btn-danger btn-sm fw-semibold px-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Export PDF
            </a>
            <a href="<?= base_url($routeBase . '/reports/excel?type=' . esc($reportType)) ?>" class="btn btn-success btn-sm fw-semibold px-3">
                <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i>Export Excel (CSV)
            </a>
        </div>
    </div>

    <h6 class="fw-bold mb-3" style="color: var(--tkt-primary);"><?= esc($report['title']) ?></h6>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:45px;">No</th>
                    <?php foreach ($report['headers'] as $h): ?>
                        <th><?= esc($h) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($report['rows'] as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <?php foreach ($row as $cell): ?>
                            <td><?= esc((string) $cell) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
