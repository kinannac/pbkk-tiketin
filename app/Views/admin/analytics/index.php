<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Analisis Statistik & Laporan Penjualan</h3>
            <p class="text-muted mb-0">Ringkasan performa transaksi tiket dan ekspor laporan resmi PDF.</p>
        </div>
    </div>

    <!-- Filter & Tombol Generate PDF -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="get" action="<?= base_url('admin/analytics') ?>" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Dari Tanggal</label>
                    <input type="date" name="start_date" value="<?= esc($startDate) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="<?= esc($endDate) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Filter Acara</label>
                    <select name="event_id" class="form-select">
                        <option value="">-- Semua Acara --</option>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= $ev['id'] ?>" <?= ($eventId == $ev['id']) ? 'selected' : '' ?>>
                                <?= esc($ev['event_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-50">Terapkan</button>
                    <a href="<?= base_url('admin/reports/pdf?start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate) . '&event_id=' . urlencode($eventId)) ?>"
                       target="_blank"
                       class="btn btn-danger w-50">
                        Cetak PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- 4 Kartu KPI -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">Total Pendapatan (Paid)</small>
                    <h4 class="fw-bold text-success mt-2 mb-0">Rp <?= number_format($kpi['total_revenue'], 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">Transaksi Lunas</small>
                    <h4 class="fw-bold text-primary mt-2 mb-0"><?= number_format($kpi['total_bookings']) ?> Pesanan</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">Tiket Terjual</small>
                    <h4 class="fw-bold text-dark mt-2 mb-0"><?= number_format($quotaStats['total_sold']) ?> / <?= number_format($quotaStats['total_quota']) ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">Rasio Okupansi Kuota</small>
                    <h4 class="fw-bold text-info mt-2 mb-0"><?= $occupancyRate ?>%</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Statistik -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Tren Pendapatan Harian</div>
                <div class="card-body">
                    <canvas id="revenueChart" height="140"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Penjualan Tiket per Acara</div>
                <div class="card-body">
                    <canvas id="eventChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dailyLabels = <?= json_encode(array_column($dailyTrend, 'trx_date')) ?>;
    const dailyData   = <?= json_encode(array_map('floatval', array_column($dailyTrend, 'daily_revenue'))) ?>;

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: dailyLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: dailyData,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.12)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    const eventLabels = <?= json_encode(array_column($eventPerf, 'event_name')) ?>;
    const eventSold   = <?= json_encode(array_map('intval', array_column($eventPerf, 'sold'))) ?>;
    const eventQuota  = <?= json_encode(array_map('intval', array_column($eventPerf, 'quota'))) ?>;

    new Chart(document.getElementById('eventChart'), {
        type: 'bar',
        data: {
            labels: eventLabels,
            datasets: [
                { label: 'Terjual', data: eventSold, backgroundColor: '#198754' },
                { label: 'Total Kuota', data: eventQuota, backgroundColor: '#dee2e6' }
            ]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>

<?= $this->endSection() ?>