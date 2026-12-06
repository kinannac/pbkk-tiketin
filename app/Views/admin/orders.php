<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h2 class="fw-bold mb-4">Semua Transaksi Pemesanan Tiket</h2>
<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pemesan</th>
                    <th>Event</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Tanggal Transaksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><span class="badge" style="background-color:#ec4899;"><?= esc($o['order_code']) ?></span></td>
                    <td><?= esc($o['user_name']) ?><br><small class="opacity-75"><?= esc($o['user_email']) ?></small></td>
                    <td><?= esc($o['event_title']) ?></td>
                    <td><?= esc($o['quantity']) ?></td>
                    <td>Rp <?= number_format($o['total_price'], 0, ',', '.') ?></td>
                    <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>