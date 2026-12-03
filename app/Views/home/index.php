<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tiketin-primary: #0F172A;
            --tiketin-secondary: #0284C7;
            --tiketin-accent: #10B981;
            --tiketin-bg: #F8FAFC;
            --tiketin-pink: #e8569f;        /* Pink cerah saat hover */
            --tiketin-pink-dark: #DB2777;   /* Pink sedikit lebih gelap saat ditekan */
        }

        /* Efek transisi halus untuk semua tombol dan link */
        .btn-accent,
        .btn-primary-tiketin,
        .btn-outline-light,
        .event-card {
            transition: all 0.25s ease;
        }

        /* Hover tombol utama & tombol aksi menjadi Pink */
        .btn-accent:hover,
        .btn-primary-tiketin:hover,
        .btn-outline-light:hover {
            background-color: var(--tiketin-pink) !important;
            border-color: var(--tiketin-pink) !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(236, 72, 153, 0.35);
        }

        /* Efek saat tombol diklik (active) */
        .btn-accent:active,
        .btn-primary-tiketin:active,
        .btn-outline-light:active {
            background-color: var(--tiketin-pink-dark) !important;
            border-color: var(--tiketin-pink-dark) !important;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--tiketin-bg);
            color: #1e293b;
        }
        .text-tiketin-accent {
            color: var(--tiketin-accent) !important;
        }
        .badge-tiketin-accent {
            background-color: var(--tiketin-accent) !important;
            color: #0f172a !important;
        }
        .text-tiketin-secondary {
            color: var(--tiketin-secondary) !important;
        }
        .navbar-tiketin {
            background-color: var(--tiketin-primary);
        }
        .hero-section {
            background: linear-gradient(180deg, var(--tiketin-primary) 0%, var(--tiketin-secondary) 100%);
            color: #ffffff;
            padding: 4.5rem 0 5.5rem;
        }
        .search-box {
            margin-top: -2.5rem;
            border-radius: 16px;
        }
        .btn-accent {
            background-color: var(--tiketin-accent);
            color: #0f172a;
            font-weight: 600;
            border: none;
        }
        .btn-accent:hover {
            background-color: #d97706;
            color: #ffffff;
        }
        .btn-primary-tiketin {
            background-color: var(--tiketin-primary);
            border-color: var(--tiketin-primary);
            color: #ffffff;
        }
        .btn-primary-tiketin:hover {
            background-color: var(--tiketin-secondary);
            border-color: var(--tiketin-secondary);
        }
        .event-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(18, 59, 114, 0.12) !important;
        }
        .event-poster {
            height: 190px;
            object-fit: cover;
            background: linear-gradient(135deg, #cbd5e1, #94a3b8);
        }
        .badge-category {
            background-color: rgba(37, 99, 235, 0.12);
            color: var(--tiketin-secondary);
            font-weight: 600;
        }
        footer {
            background-color: var(--tiketin-primary);
            color: #cbd5e1;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-tiketin sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <i class="bi bi-ticket-perforated-fill text-ticketing-accent"></i> TIKETIN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navTiketin">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navTiketin">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="<?= site_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#katalog-event">Jelajahi Acara</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kategori-event">Kategori</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <span class="navbar-text text-white me-2 small">Halo, <?= esc(session()->get('name')) ?></span>
                        <form action="<?= site_url('logout') ?>" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-light btn-sm px-3">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                        <a href="<?= site_url('register') ?>" class="btn btn-accent btn-sm px-3">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container text-center">
            <span class="badge badge-tiketin-accent px-3 py-2 rounded-pill mb-3 fw-semibold">
                Platform Pemesanan & Pengelolaan E-Ticket Digital
            </span>
            <h1 class="display-5 fw-bold mb-3">Temukan & Pesan Tiket Acara Favoritmu dengan Mudah</h1>
            <p class="lead text-white-50 mx-auto mb-4" style="max-width: 680px;">
                Mulai dari seminar, konser musik, hingga festival dan kegiatan komunitas. Dapatkan e-ticket instan ber-QR Code aman tanpa antre.
            </p>
            <a href="#katalog-event" class="btn btn-accent btn-lg px-4 shadow-sm">
                <i class="bi bi-search me-1"></i> Cari Acara Sekarang
            </a>
        </div>
    </header>

    <!-- Search & Filter Box -->
    <section class="container">
        <div class="card search-box border-0 shadow p-4 bg-white">
            <form action="<?= site_url('/') ?>#katalog-event" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold small text-muted">Nama Acara atau Lokasi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 bg-light"
                               placeholder="Cari konser, seminar, venue..." value="<?= esc($selectedKeyword) ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-muted">Kategori Acara</label>
                    <select name="category" class="form-select bg-light">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (string) $selectedCategory === (string) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary-tiketin fw-semibold py-2">
                        <i class="bi bi-funnel me-1"></i> Tampilkan Acara
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Kategori Populer -->
    <section id="kategori-event" class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0" style="color: var(--tiketin-primary);">Kategori Acara</h4>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg">
                    <a href="<?= site_url('/?category=' . $cat['id']) ?>#katalog-event" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 text-center p-3 event-card">
                            <div class="mb-2 fs-3 text-tiketin-secondary"><i class="bi bi-calendar-event"></i></div>
                            <h6 class="fw-semibold text-dark mb-1"><?= esc($cat['category_name']) ?></h6>
                            <small class="text-muted"><?= esc($cat['description'] ?? 'Lihat semua acara') ?></small>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Event Populer -->
    <?php if (! empty($popularEvents)): ?>
    <section class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0" style="color: var(--tiketin-primary);">Event Populer</h4>
                <small class="text-muted">Acara dengan peminat tertinggi saat ini</small>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($popularEvents as $pop): ?>
                <div class="col-md-4">
                    <div class="card event-card shadow-sm h-100">
                        <?php if (! empty($pop['poster'])): ?>
                            <img src="<?= base_url('uploads/posters/' . esc($pop['poster'])) ?>" class="event-poster w-100" alt="<?= esc($pop['event_name']) ?>">
                        <?php else: ?>
                            <div class="event-poster d-flex align-items-center justify-content-center text-white">
                                <i class="bi bi-music-note-beamed display-4 opacity-75"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge badge-category px-2 py-1 rounded"><?= esc($pop['category_name'] ?? 'Umum') ?></span>
                            </div>
                            <h5 class="card-title fw-bold"><?= esc($pop['event_name']) ?></h5>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($pop['event_date'])) ?>
                                &bull; <?= substr($pop['start_time'], 0, 5) ?> WIB
                            </p>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-geo-alt me-1"></i> <?= esc($pop['venue']) ?>
                            </p>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">Mulai dari</small>
                                    <span class="fw-bold text-primary">
                                        <?= $pop['min_price'] !== null ? 'Rp ' . number_format((float) $pop['min_price'], 0, ',', '.') : 'Gratis' ?>
                                    </span>
                                </div>
                                <a href="<?= site_url('events/' . esc($pop['slug'])) ?>" class="btn btn-primary-tiketin btn-sm px-3">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Daftar / Katalog Acara Terbaru -->
    <section id="katalog-event" class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0" style="color: var(--tiketin-primary);">Daftar Acara Tersedia</h4>
                <small class="text-muted">Menampilkan <?= count($events) ?> acara aktif</small>
            </div>
            <?php if ($selectedKeyword !== '' || ! empty($selectedCategory)): ?>
                <a href="<?= site_url('/') ?>#katalog-event" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php if (empty($events)): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-5 text-center">
                        <i class="bi bi-calendar-x display-4 text-muted mb-3"></i>
                        <h5 class="fw-semibold">Belum ada acara yang sesuai</h5>
                        <p class="text-muted mb-0">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($events as $event): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card event-card shadow-sm h-100">
                            <?php if (! empty($event['poster'])): ?>
                                <img src="<?= base_url('uploads/posters/' . esc($event['poster'])) ?>" class="event-poster w-100" alt="<?= esc($event['event_name']) ?>">
                            <?php else: ?>
                                <div class="event-poster d-flex align-items-center justify-content-center text-white">
                                    <i class="bi bi-ticket-detailed display-4 opacity-75"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge badge-category px-2 py-1 rounded"><?= esc($event['category_name'] ?? 'Acara') ?></span>
                                    <?php if ((int) ($event['total_available'] ?? 0) > 0): ?>
                                        <span class="badge bg-success-subtle text-success">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger">Habis</span>
                                    <?php endif; ?>
                                </div>
                                <h5 class="card-title fw-bold"><?= esc($event['event_name']) ?></h5>
                                <p class="text-muted small mb-1">
                                    <i class="bi bi-calendar-check me-1"></i> <?= date('d M Y', strtotime($event['event_date'])) ?>
                                    (<?= substr($event['start_time'], 0, 5) ?> - <?= substr($event['end_time'], 0, 5) ?>)
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-geo-alt-fill me-1"></i> <?= esc($event['venue']) ?>
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Harga Tiket</small>
                                        <span class="fw-bold" style="color: var(--tiketin-primary);">
                                            <?= $event['min_price'] !== null ? 'Rp ' . number_format((float) $event['min_price'], 0, ',', '.') : 'TBA' ?>
                                        </span>
                                    </div>
                                    <a href="<?= site_url('events/' . esc($event['slug'])) ?>" class="btn btn-accent btn-sm px-3">
                                        Pesan Tiket
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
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