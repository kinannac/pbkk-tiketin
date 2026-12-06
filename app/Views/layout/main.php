<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIKETIN - Platform Pemesanan & Pengelolaan Tiket Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tiketin-primary: #0F172A;
            --tiketin-secondary: #0284C7;
            --tiketin-accent: #10B981;
            --tiketin-bg: #F8FAFC;
            --tiketin-pink: #EC4899;
            --tiketin-pink-dark: #DB2777;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--tiketin-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main { flex: 1; }
        .navbar-tiketin {
            background-color: var(--tiketin-primary);
        }
        /* Card bersih putih dengan bayangan halus seperti halaman depan */
        .glass-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
            color: #1e293b;
        }
        /* Tombol Utama Hijau Mint + Hover Pink */
        .btn-pink, .btn-green, .btn-accent {
            background-color: var(--tiketin-accent);
            border-color: var(--tiketin-accent);
            color: #0f172a;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-primary-tiketin {
            background-color: var(--tiketin-primary);
            border-color: var(--tiketin-primary);
            color: #ffffff;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-outline-light {
            transition: all 0.25s ease;
        }
        .btn-pink:hover, .btn-green:hover, .btn-accent:hover,
        .btn-primary-tiketin:hover, .btn-outline-light:hover {
            background-color: var(--tiketin-pink) !important;
            border-color: var(--tiketin-pink) !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(236, 72, 153, 0.35);
        }
        .btn-pink:active, .btn-green:active, .btn-accent:active,
        .btn-primary-tiketin:active, .btn-outline-light:active {
            background-color: var(--tiketin-pink-dark) !important;
            border-color: var(--tiketin-pink-dark) !important;
        }
        /* Penyesuaian teks & tabel agar terbaca jelas di latar putih */
        .text-light {
            color: #64748b !important;
        }
        .table-dark {
            --bs-table-color: #1e293b;
            --bs-table-bg: #ffffff;
            --bs-table-hover-color: #0f172a;
            --bs-table-hover-bg: #f1f5f9;
            border-color: #e2e8f0;
        }
        .form-control, .form-select {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #0f172a;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: var(--tiketin-accent);
            color: #0f172a;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.2);
        }
        footer {
            background-color: var(--tiketin-primary);
            color: #cbd5e1;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-tiketin sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
            <i class="bi bi-ticket-perforated-fill" style="color: var(--tiketin-accent);"></i> TIKETIN
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/#katalog-event') ?>">Jelajahi Acara</a></li>
                
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php if (in_array(session()->get('role_name'), ['super_admin', 'event_organizer'])): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/dashboard') ?>">Kelola Acara</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/bookings') ?>">Data Transaksi</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('my-tickets') ?>">E-Ticket Saya</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php 
                        $roleLabel = match(session()->get('role_name')) {
                            'super_admin'     => 'Super Admin',
                            'event_organizer' => 'Organizer',
                            'ticket_officer'  => 'Officer',
                            default           => 'Customer',
                        };
                    ?>
                    <div class="d-flex align-items-center gap-2 me-2">
                        <span class="text-white small fw-medium">
                            <i class="bi bi-person-circle me-1" style="color: var(--tiketin-accent);"></i><?= esc(session()->get('name')) ?>
                        </span>
                        <span class="badge rounded-pill" style="background-color: rgba(16, 185, 129, 0.2); color: #10B981; border: 1px solid #10B981; font-size: 0.7rem;">
                            <?= $roleLabel ?>
                        </span>
                    </div>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm px-3">Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-accent btn-sm px-3">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main>
    <?= $this->renderSection('hero') ?>

    <div class="container py-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="mb-2 mb-md-0">
            <strong class="text-white">TIKETIN</strong> &mdash; Platform Pemesanan & Pengelolaan Tiket Digital
        </div>
        <div class="small">
            &copy; <?= date('Y') ?> TIKETIN. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>