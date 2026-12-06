<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Management Portal — TIKETIN') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tkt-primary: #123B72;
            --tkt-secondary: #2563EB;
            --tkt-accent: #F59E0B;
            --tkt-bg: #F1F5F9;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: var(--tkt-bg);
            color: #1E293B;
        }
        .sidebar {
            width: 262px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0D2B54 0%, #123B72 100%);
            color: #ffffff;
            flex-shrink: 0;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.82);
            padding: 10px 16px;
            border-radius: 10px;
            margin-bottom: 4px;
            font-weight: 500;
            font-size: 0.92rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-weight: 600;
        }
        .sidebar .nav-link i {
            width: 22px;
            display: inline-block;
            color: var(--tkt-accent);
        }
        .stat-card {
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .btn-tiketin {
            background-color: var(--tkt-secondary);
            color: #ffffff;
            font-weight: 600;
            border: none;
        }
        .btn-tiketin:hover {
            background-color: var(--tkt-primary);
            color: #ffffff;
        }
    </style>
</head>
<body>
<?php
    $role = (string) session()->get('role_name');
    $uri  = uri_string();
    $base = ($role === 'organizer') ? 'organizer' : 'admin';
?>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column">
        <a href="<?= base_url('/') ?>" class="text-decoration-none text-white d-flex align-items-center gap-2 mb-4 px-2 pt-1">
            <span class="badge bg-warning text-dark fs-6 fw-bold"><i class="bi bi-ticket-perforated-fill me-1"></i>TIKETIN</span>
            <span class="small text-white-50 fw-semibold">Management</span>
        </a>

        <div class="px-2 mb-3">
            <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                <div class="fw-bold small text-white text-truncate"><?= esc(session()->get('user_name')) ?></div>
                <span class="badge bg-warning text-dark mt-1"><?= esc(session()->get('role_label') ?: strtoupper($role)) ?></span>
            </div>
        </div>

        <nav class="nav flex-column flex-grow-1">
            <?php if ($role === 'admin' || $role === 'organizer'): ?>
                <a class="nav-link <?= str_contains($uri, 'dashboard') ? 'active' : '' ?>" href="<?= base_url($base . '/dashboard') ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard Statistik
                </a>
                <?php if ($role === 'admin'): ?>
                    <a class="nav-link <?= str_contains($uri, 'users') ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                        <i class="bi bi-people-fill"></i> Data Pengguna & Role
                    </a>
                    <a class="nav-link <?= str_contains($uri, 'categories') && !str_contains($uri, 'ticket') ? 'active' : '' ?>" href="<?= base_url('admin/categories') ?>">
                        <i class="bi bi-tags-fill"></i> Kategori Acara
                    </a>
                <?php endif; ?>
                <a class="nav-link <?= str_contains($uri, '/events') ? 'active' : '' ?>" href="<?= base_url($base . '/events') ?>">
                    <i class="bi bi-calendar2-event-fill"></i> Kelola Acara (Events)
                </a>
                <a class="nav-link <?= str_contains($uri, 'ticket-categories') ? 'active' : '' ?>" href="<?= base_url($base . '/ticket-categories') ?>">
                    <i class="bi bi-ticket-detailed-fill"></i> Kategori & Kuota Tiket
                </a>
                <a class="nav-link <?= str_contains($uri, 'bookings') ? 'active' : '' ?>" href="<?= base_url($base . '/bookings') ?>">
                    <i class="bi bi-receipt-cutoff"></i> Data Pemesanan
                </a>
                <a class="nav-link <?= str_contains($uri, 'payments') ? 'active' : '' ?>" href="<?= base_url($base . '/payments') ?>">
                    <i class="bi bi-credit-card-2-front-fill"></i> Verifikasi Pembayaran
                </a>
                <?php if ($role === 'admin'): ?>
                    <a class="nav-link <?= str_contains($uri, 'e-tickets') ? 'active' : '' ?>" href="<?= base_url('admin/e-tickets') ?>">
                        <i class="bi bi-qr-code"></i> Data E-Tickets
                    </a>
                <?php endif; ?>
                <a class="nav-link <?= str_contains($uri, 'check-in') ? 'active' : '' ?>" href="<?= base_url($base . '/check-in') ?>">
                    <i class="bi bi-qr-code-scan"></i> Validasi QR Check-In
                </a>
                <a class="nav-link <?= str_contains($uri, 'reports') ? 'active' : '' ?>" href="<?= base_url($base . '/reports') ?>">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan (PDF & Excel)
                </a>
                <?php if ($role === 'admin'): ?>
                    <a class="nav-link <?= str_contains($uri, 'settings') ? 'active' : '' ?>" href="<?= base_url('admin/settings') ?>">
                        <i class="bi bi-shield-lock-fill"></i> Settings & Audit Log
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a class="nav-link active" href="<?= base_url('officer/scanner') ?>">
                    <i class="bi bi-qr-code-scan"></i> Pemindai QR Check-In
                </a>
            <?php endif; ?>
        </nav>

        <div class="mt-4 pt-3 border-top border-light border-opacity-25">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm w-100 mb-2">
                <i class="bi bi-globe me-1"></i> Lihat Portal Publik
            </a>
            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold text-dark">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout Sesi
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-grow-1 p-4" style="min-width: 0;">
        <header class="d-flex justify-content-between align-items-center bg-white p-3 px-4 rounded-4 shadow-sm mb-4 border">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--tkt-primary);"><?= esc($title ?? 'Management Portal') ?></h5>
                <small class="text-muted">TIKETIN Online Ticket Booking & Management System</small>
            </div>
            <div class="text-end small">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                    <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i') ?> WIB
                </span>
            </div>
        </header>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger border-0 shadow-sm">
                <ul class="mb-0 small">
                    <?php foreach ($errors as $e): ?>
                        <li><?= esc($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
