<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h2 class="fw-bold mb-4">Tiket Saya</h2>
<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Nama Event</th>
                    <th>Jadwal & Lokasi</th>
                    <th>Jumlah</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="text-center py-4">Kamu belum memiliki riwayat pemesanan tiket.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><span class="badge bg-pink" style="background-color:#ec4899;"><?= esc($o['order_code']) ?></span></td>
                        <td class="fw-semibold"><?= esc($o['event_title']) ?></td>
                        <td>
                            <small class="d-block"><?= date('d M Y, H:i', strtotime($o['event_date'])) ?></small>
                            <small class="text-light opacity-75"><?= esc($o['location']) ?></small>
                        </td>
                        <td><?= esc($o['quantity']) ?> Tiket</td>
                        <td>Rp <?= number_format($o['total_price'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-success"><?= strtoupper($o['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>