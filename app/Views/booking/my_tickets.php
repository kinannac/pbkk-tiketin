<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h2 class="fw-bold mb-4 text-dark">Riwayat Booking & E-Ticket Saya</h2>

<!-- TABEL RIWAYAT TRANSAKSI -->
<div class="glass-card p-4 mb-5">
    <h5 class="fw-bold mb-3" style="color:#10B981;">Daftar Transaksi Booking</h5>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Acara</th>
                    <th>Kategori Tiket</th>
                    <th>Jumlah</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="6" class="text-center py-3 text-muted">Belum ada transaksi pemesanan.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><span class="badge" style="background-color:#ec4899;"><?= esc($b['booking_code']) ?></span></td>
                        <td>
                            <strong><?= esc($b['event_name']) ?></strong><br>
                            <small class="text-muted"><?= esc($b['venue']) ?> • <?= date('d M Y', strtotime($b['event_date'])) ?></small>
                        </td>
                        <td><?= esc($b['ticket_name']) ?></td>
                        <td><?= esc($b['quantity']) ?> Tiket</td>
                        <td class="fw-semibold">Rp <?= number_format($b['total_amount'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-success"><?= esc($b['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- E-TICKET DIKELOMPOKKAN PER TRANSAKSI / ACARA -->
<?php if (!empty($groupedTickets)): ?>
<h5 class="fw-bold mb-3" style="color:#ec4899;">E-Ticket Aktif (Siap Scan Gate)</h5>

<div class="row g-4">
<?php foreach ($groupedTickets as $group): ?>
    <?php $isSingle = count($group['items']) === 1; ?>
    <div class="<?= $isSingle ? 'col-lg-6' : 'col-12' ?>">
        <div class="glass-card p-4 h-100 rounded-4 border-start border-4 shadow-sm" style="border-color:#10B981 !important;">
            <!-- Header Grup Transaksi / Acara -->
            <div class="pb-3 mb-3 border-bottom">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge" style="background-color:#ec4899;"><?= esc($group['booking_code']) ?></span>
                    <span class="badge" style="background-color:#10B981; color:#0F172A;"><?= esc($group['ticket_name']) ?> • <?= count($group['items']) ?> Tiket</span>
                </div>
                <h4 class="fw-bold text-dark mb-1"><?= esc($group['event_name']) ?></h4>
                <p class="small text-muted mb-0">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($group['venue']) ?> &nbsp;|&nbsp;
                    <i class="bi bi-calendar3 text-primary me-1"></i><?= date('d M Y', strtotime($group['event_date'])) ?> • <?= substr($group['start_time'], 0, 5) ?> WIB
                </p>
            </div>

            <!-- Daftar Lembar Tiket di Dalam 1 Transaksi Tersebut -->
            <div class="row g-3">
                <?php foreach ($group['items'] as $idx => $et): ?>
                <div class="<?= $isSingle ? 'col-12' : 'col-md-6' ?>">
                    <div class="p-3 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-3">
                        <div class="overflow-hidden">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-success"><?= esc($et['status']) ?></span>
                                <small class="text-muted fw-semibold">Tiket #<?= $idx + 1 ?></small>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark"><?= esc($et['ticket_code']) ?></h6>
                            <p class="small mb-1 text-secondary">Pemegang: <strong><?= esc($et['attendee_name']) ?></strong></p>
                            <code class="small text-primary d-block text-truncate" style="max-width: 220px;">QR: <?= esc($et['qr_token']) ?></code>
                        </div>
                        <div class="text-center flex-shrink-0 bg-white p-2 rounded-3 border shadow-sm">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=85x85&data=<?= urlencode($et['qr_token']) ?>" 
                                 alt="QR <?= esc($et['ticket_code']) ?>" 
                                 width="85" height="85">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>