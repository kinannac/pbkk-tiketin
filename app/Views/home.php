<?= $this->extend('layout/main') ?>

<?= $this->section('hero') ?>
<!-- HERO SECTION DENGAN ORGANIC DISSOLVE KE BACKGROUND -->
<section style="
    position: relative;
    background: linear-gradient(180deg, #0F172A 0%, #0369A1 42%, #0284C7 70%, #0D9488 90%, rgba(16, 185, 129, 0.25) 100%);
    color: #ffffff;
    padding: 4.5rem 0 13rem 0;
    margin-bottom: -10.5rem;
    -webkit-mask-image: linear-gradient(to bottom, #000000 38%, rgba(0, 0, 0, 0.8) 62%, rgba(0, 0, 0, 0.28) 84%, transparent 100%);
    mask-image: linear-gradient(to bottom, #000000 38%, rgba(0, 0, 0, 0.8) 62%, rgba(0, 0, 0, 0.28) 84%, transparent 100%);
">
    <div class="container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background-color: #10B981; color: #0F172A;">
            Platform Pemesanan & Pengelolaan E-Ticket Digital
        </span>
        <h1 class="display-5 fw-bold mb-3">
            Temukan & Pesan Tiket Acara Favoritmu dengan Mudah
        </h1>
        <p class="lead mx-auto mb-4" style="max-width: 680px; color: #e2e8f0; font-size: 1.05rem;">
            Mulai dari seminar, konser musik, hingga festival dan kegiatan komunitas. Dapatkan e-ticket instan ber-QR Code aman tanpa antre.
        </p>
        <a href="#katalog-event" class="btn btn-accent btn-lg px-4 py-2 rounded-3 shadow-sm">
            <i class="bi bi-search me-2"></i>Cari Acara Sekarang
        </a>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- FILTER & SEARCH CARD (GLASSMORPHISM) -->
<div style="position: relative; z-index: 10;">
        <div class="p-4 rounded-4 shadow-sm border" style="background: rgba(255, 255, 255, 0.65); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(12px);">
        <form action="<?= base_url('/') ?>#katalog-event" method="get" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold small text-dark">Nama Acara atau Lokasi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="keyword" class="form-control border-start-0 bg-light" placeholder="Cari konser, seminar, venue..." value="<?= esc($_GET['keyword'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-dark">Kategori Acara</label>
                <select name="category" class="form-select bg-light">
                    <option value="">Semua Kategori</option>
                    <option value="Seminar & Workshop" <?= (($_GET['category'] ?? '') === 'Seminar & Workshop') ? 'selected' : '' ?>>Seminar & Workshop</option>
                    <option value="Konser & Pertunjukan" <?= (($_GET['category'] ?? '') === 'Konser & Pertunjukan') ? 'selected' : '' ?>>Konser & Pertunjukan</option>
                    <option value="Kegiatan Pendidikan" <?= (($_GET['category'] ?? '') === 'Kegiatan Pendidikan') ? 'selected' : '' ?>>Kegiatan Pendidikan</option>
                    <option value="Festival & Pameran" <?= (($_GET['category'] ?? '') === 'Festival & Pameran') ? 'selected' : '' ?>>Festival & Pameran</option>
                    <option value="Kegiatan Komunitas" <?= (($_GET['category'] ?? '') === 'Kegiatan Komunitas') ? 'selected' : '' ?>>Kegiatan Komunitas</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary-tiketin w-100 py-2">
                    <i class="bi bi-funnel me-1"></i> Tampilkan Acara
                </button>
            </div>
        </form>
    </div>
</div>

<!-- KATEGORI ACARA -->
<div class="mt-5">
    <h4 class="fw-bold mb-3 text-dark">Kategori Acara</h4>
    <div class="row g-3">
        <?php
        $kategoriList = [
            ['nama' => 'Seminar & Workshop', 'desc' => 'Kegiatan edukasi, pelatihan praktis, dan seminar profesional'],
            ['nama' => 'Konser & Pertunjukan', 'desc' => 'Pertunjukan musik langsung, teater, dan hiburan'],
            ['nama' => 'Kegiatan Pendidikan', 'desc' => 'Kompetisi akademik, kuliah umum, dan konferensi'],
            ['nama' => 'Festival & Pameran', 'desc' => 'Pameran seni, bazar kreatif, dan festival budaya'],
            ['nama' => 'Kegiatan Komunitas', 'desc' => 'Meetup komunitas, gathering, dan kegiatan sosial'],
        ];
        ?>
        <?php foreach ($kategoriList as $kat): ?>
        <div class="col-6 col-md">
            <a href="<?= base_url('/?category=' . urlencode($kat['nama'])) ?>#katalog-event" class="text-decoration-none">
                <div class="bg-white p-3 rounded-4 border shadow-sm text-center h-100 category-card-hover">
                    <div class="mb-2 fs-4" style="color: #0284C7;"><i class="bi bi-calendar-event"></i></div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;"><?= esc($kat['nama']) ?></h6>
                    <p class="text-muted mb-0" style="font-size: 0.75rem;"><?= esc($kat['desc']) ?></p>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- KATALOG ACARA -->
<div class="mt-5" id="katalog-event">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-dark mb-0">Acara Tersedia</h4>
        <?php if (!empty($_GET['keyword']) || !empty($_GET['category'])): ?>
            <a href="<?= base_url('/') ?>#katalog-event" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
        <?php endif; ?>
    </div>

    <?php
    $keywordFilter  = strtolower(trim($_GET['keyword'] ?? ''));
    $categoryFilter = $_GET['category'] ?? '';
    $filteredEvents = array_filter($events, function ($ev) use ($keywordFilter, $categoryFilter) {
        $matchKeyword  = $keywordFilter === '' || str_contains(strtolower($ev['event_name'] . ' ' . $ev['venue']), $keywordFilter);
        $matchCategory = $categoryFilter === '' || ($ev['category_name'] ?? '') === $categoryFilter;
        return $matchKeyword && $matchCategory;
    });
    ?>

    <div class="row g-4">
        <?php if (empty($filteredEvents)): ?>
            <div class="col-12">
                <div class="bg-white p-5 rounded-4 border text-center">
                    <p class="text-muted mb-0">Belum ada acara yang sesuai dengan pencarianmu.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($filteredEvents as $event): ?>
            <div class="col-md-4">
                <div class="bg-white rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between overflow-hidden">
                    <div class="p-4">
                        <span class="badge mb-2" style="background-color: #10B981; color: #0F172A;">
                            <?= esc($event['category_name'] ?? 'Acara') ?>
                        </span>
                        <h5 class="fw-bold text-dark mb-2"><?= esc($event['event_name']) ?></h5>
                        <p class="small text-muted mb-1">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($event['venue']) ?>
                        </p>
                        <p class="small text-muted mb-3">
                            <i class="bi bi-calendar3 text-primary me-1"></i><?= date('d M Y', strtotime($event['event_date'])) ?> • <?= substr($event['start_time'], 0, 5) ?> WIB
                        </p>
                        <p class="small text-secondary mb-0">
                            <?= esc(substr($event['description'] ?? '', 0, 100)) ?>...
                        </p>
                    </div>
                    <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
                        <div>
                            <small class="d-block text-muted" style="font-size: 0.75rem;">Mulai Dari</small>
                            <span class="fw-bold fs-6" style="color: #0284C7;">
                                <?= isset($event['min_price']) && $event['min_price'] !== null ? 'Rp ' . number_format($event['min_price'], 0, ',', '.') : 'Gratis' ?>
                            </span>
                        </div>
                        <a href="<?= base_url('event/' . $event['slug']) ?>" class="btn btn-accent btn-sm px-3">
                            Pilih Tiket
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>