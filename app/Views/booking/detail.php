<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="glass-card p-4">
            <span class="badge mb-2" style="background-color:#10b981;"><?= esc($event['category_name']) ?></span>
            <h2 class="fw-bold"><?= esc($event['event_name']) ?></h2>
            <p class="small text-light opacity-75 mb-2">Diselenggarakan oleh: <strong><?= esc($event['organizer_name']) ?></strong></p>
            <p class="mb-1">📍 <strong>Venue:</strong> <?= esc($event['venue']) ?> (<?= esc($event['address']) ?>)</p>
            <p class="mb-3">🗓️ <strong>Jadwal:</strong> <?= date('d M Y', strtotime($event['event_date'])) ?>, <?= substr($event['start_time'], 0, 5) ?> - <?= substr($event['end_time'], 0, 5) ?> WIB</p>
            <p class="text-light opacity-75"><?= esc($event['description']) ?></p>
            <hr class="border-secondary">

            <h5 class="fw-bold mb-3">Pilih Kategori Tiket</h5>
            <?php if (empty($tickets)): ?>
                <p class="text-warning">Kategori tiket belum tersedia untuk acara ini.</p>
            <?php else: ?>
                <form action="<?= base_url('booking/checkout') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <?php foreach ($tickets as $t): ?>
                            <?php $sisa = $t['quota'] - $t['sold_qty'] - $t['reserved_qty']; ?>
                            <label class="d-block glass-card p-3 mb-2" style="cursor:pointer;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <input type="radio" name="ticket_category_id" value="<?= $t['id'] ?>" <?= $sisa <= 0 ? 'disabled' : 'required' ?> class="form-check-input me-2">
                                        <strong class="fs-5"><?= esc($t['ticket_name']) ?></strong>
                                        <span class="badge bg-dark ms-2">Sisa: <?= $sisa ?> | Maks: <?= $t['max_per_order'] ?>/order</span>
                                    </div>
                                    <span class="fw-bold fs-5" style="color:#f472b6;">Rp <?= number_format($t['price'], 0, ',', '.') ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Tiket</label>
                            <input type="number" name="quantity" class="form-control" min="1" max="10" value="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="QRIS" class="text-dark">QRIS</option>
                                <option value="Virtual Account" class="text-dark">Virtual Account</option>
                                <option value="E-Wallet" class="text-dark">E-Wallet</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-pink w-100 fw-bold">Bayar & Pesan Tiket</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>