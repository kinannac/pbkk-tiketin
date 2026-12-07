<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center align-items-start g-3 my-2">
    <!-- TOMBOL BACK DI SISI KIRI CARD -->
    <div class="col-12 col-lg-2 d-flex justify-content-lg-end">
        <a href="<?= base_url('/#katalog-event') ?>" 
           class="btn bg-white border shadow-sm rounded-pill px-3 py-2 fw-semibold text-dark d-inline-flex align-items-center gap-2 btn-back-tiketin">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <!-- CARD DETAIL ACARA DI TENGAH -->
    <div class="col-12 col-lg-8">
        <div class="glass-card p-4 p-md-5 rounded-4 border shadow-sm">
            <span class="badge mb-2" style="background-color:#10B981; color:#0F172A;"><?= esc($event['category_name']) ?></span>
            <h2 class="fw-bold text-dark"><?= esc($event['event_name']) ?></h2>
            <p class="small text-muted mb-2">Diselenggarakan oleh: <strong class="text-dark"><?= esc($event['organizer_name']) ?></strong></p>
            <p class="mb-1 text-dark">📍 <strong>Venue:</strong> <?= esc($event['venue']) ?> (<?= esc($event['address']) ?>)</p>
            <p class="mb-3 text-dark">🗓️ <strong>Jadwal:</strong> <?= date('d M Y', strtotime($event['event_date'])) ?>, <?= substr($event['start_time'], 0, 5) ?> - <?= substr($event['end_time'], 0, 5) ?> WIB</p>
            <p class="text-secondary"><?= esc($event['description']) ?></p>
            <hr class="border-secondary-subtle">

            <h5 class="fw-bold mb-3 text-dark">Pilih Kategori Tiket</h5>
            <?php if (empty($tickets)): ?>
                <p class="text-warning fw-semibold">Kategori tiket belum tersedia untuk acara ini.</p>
            <?php else: ?>
                <form action="<?= base_url('booking/checkout') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <?php foreach ($tickets as $t): ?>
                            <?php $sisa = $t['quota'] - $t['sold_qty'] - $t['reserved_qty']; ?>
                            <label class="d-block glass-card p-3 mb-2 border rounded-3 ticket-option-card" style="cursor:pointer;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <input type="radio" name="ticket_category_id" value="<?= $t['id'] ?>" <?= $sisa <= 0 ? 'disabled' : 'required' ?> class="form-check-input me-2">
                                        <strong class="fs-5 text-dark"><?= esc($t['ticket_name']) ?></strong>
                                        <span class="badge bg-dark ms-2">Sisa: <?= $sisa ?> | Maks: <?= $t['max_per_order'] ?>/order</span>
                                    </div>
                                    <span class="fw-bold fs-5" style="color:#EC4899;">Rp <?= number_format($t['price'], 0, ',', '.') ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Jumlah Tiket</label>
                            <input type="number" name="quantity" class="form-control" min="1" max="10" value="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="QRIS">QRIS</option>
                                <option value="Virtual Account">Virtual Account</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-accent w-100 fw-bold py-2">Bayar & Pesan Tiket</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kolom penyeimbang kanan agar card tetap presisi di tengah layar desktop -->
    <div class="d-none d-lg-block col-lg-2"></div>
</div>

<style>
    .btn-back-tiketin {
        transition: all 0.2s ease;
    }
    .btn-back-tiketin:hover {
        border-color: #EC4899 !important;
        color: #EC4899 !important;
        transform: translateX(-3px);
        box-shadow: 0 6px 16px rgba(236, 72, 153, 0.15) !important;
    }
    .ticket-option-card {
        transition: all 0.2s ease;
    }
    .ticket-option-card:hover {
        border-color: #EC4899 !important;
        box-shadow: 0 4px 12px rgba(236, 72, 153, 0.1);
    }
</style>

<?= $this->endSection() ?>