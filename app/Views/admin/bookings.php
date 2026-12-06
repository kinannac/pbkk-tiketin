<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h2 class="fw-bold mb-4">Semua Data Transaksi Booking</h2>
<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Customer</th>
                    <th>Acara</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Waktu Booking</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><span class="badge" style="background-color:#ec4899;"><?= esc($b['booking_code']) ?></span></td>
                    <td><?= esc($b['customer_name']) ?><br><small class="opacity-75"><?= esc($b['customer_email']) ?></small></td>
                    <td><?= esc($b['event_name']) ?></td>
                    <td>Rp <?= number_format($b['total_amount'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-success"><?= esc($b['status']) ?></span></td>
                    <td><?= date('d M Y H:i', strtotime($b['booking_date'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>