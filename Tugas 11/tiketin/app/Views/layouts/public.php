<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'TIKETIN — Online Ticket Booking System') ?></title>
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
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--tkt-bg);
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-tiketin {
            background: linear-gradient(90deg, #0F3160 0%, #123B72 60%, #1D4ED8 100%);
            box-shadow: 0 4px 16px rgba(18, 59, 114, 0.18);
        }
        .brand-badge {
            background-color: var(--tkt-accent);
            color: #0F172A;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 8px;
            letter-spacing: 0.5px;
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
        .btn-accent {
            background-color: var(--tkt-accent);
            color: #0F172A;
            font-weight: 700;
            border: none;
        }
        .btn-accent:hover {
            background-color: #D97706;
            color: #ffffff;
        }
        .card-event {
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
        }
        .card-event:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(18, 59, 114, 0.12);
        }
        .card-event img {
            height: 205px;
            object-fit: cover;
            width: 100%;
        }
        .hero-tiketin {
            background: linear-gradient(135deg, #123B72 0%, #1E40AF 55%, #2563EB 100%);
            color: #ffffff;
            padding: 64px 0 56px;
            position: relative;
            overflow: hidden;
        }
        footer {
            background-color: #0F172A;
            color: #CBD5E1;
            margin-top: auto;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-tiketin py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
            <span class="brand-badge"><i class="bi bi-ticket-perforated-fill me-1"></i>TIKETIN</span>
            <span class="d-none d-sm-inline small fw-semibold text-white-50">Online Ticket System</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item"><a class="nav-link text-white" href="<?= base_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="<?= base_url('events') ?>">Jelajahi Acara</a></li>
                <?php if (session()->get('isLoggedIn') && session()->get('role_name') === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link text-white" href="<?= base_url('customer/bookings') ?>">Riwayat Booking</a></li>
                    <li class="nav-item"><a class="nav-link text-warning fw-semibold" href="<?= base_url('customer/tickets') ?>"><i class="bi bi-qr-code me-1"></i>E-Ticket Saya</a></li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php
                        $role = session()->get('role_name');
                        $dashUrl = match ($role) {
                            'admin'     => base_url('admin/dashboard'),
                            'organizer' => base_url('organizer/dashboard'),
                            'officer'   => base_url('officer/scanner'),
                            default     => base_url('customer/dashboard'),
                        };
                    ?>
                    <a href="<?= $dashUrl ?>" class="btn btn-light btn-sm fw-semibold px-3">
                        <i class="bi bi-speedometer2 me-1 text-primary"></i><?= esc(session()->get('user_name')) ?>
                        <span class="badge bg-primary ms-1"><?= esc(strtoupper($role)) ?></span>
                    </a>
                    <?php if ($role === 'customer'): ?>
                        <a href="<?= base_url('customer/profile') ?>" class="btn btn-outline-light btn-sm"><i class="bi bi-person-gear"></i></a>
                    <?php endif; ?>
                    <form action="<?= base_url('logout') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-accent btn-sm px-3"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm px-3 fw-semibold">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-accent btn-sm px-3">Daftar Akun</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-3">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger shadow-sm border-0">
            <div class="fw-bold mb-1"><i class="bi bi-x-octagon-fill me-1"></i>Periksa kembali isian formulir:</div>
            <ul class="mb-0 small">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<main class="flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>

<footer class="py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>
            <span class="fw-bold text-white"><i class="bi bi-ticket-perforated-fill text-warning me-1"></i>TIKETIN</span>
            <span class="small ms-2 text-secondary">Online Ticket Booking & Management System — CodeIgniter 4</span>
        </div>
        <div class="small text-secondary">
            Tugas 12 PBKK &bull; Maleka Ghaniya (5025241189)
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
