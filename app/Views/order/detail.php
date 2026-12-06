<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="glass-card p-4">
            <span class="badge mb-2" style="background-color:#10b981;"><?= esc($event['category']) ?></span>
            <h2 class="fw-bold"><?= esc($event['title']) ?></h2>
            <p class="mb-1">📍 <strong>Lokasi:</strong> <?= esc($event['location']) ?></p>
            <p class="mb-1">🗓️ <strong>Waktu:</strong> <?= date('d M Y, H:i', strtotime($event['event_date'])) ?> WIB</p>
            <p class="mb-3">🎟️ <strong>Sisa Kuota:</strong> <?= esc($event['quota']) ?> tiket</p>
            <p class="text-light opacity-75"><?= esc($event['description']) ?></p>
            <hr class="border-secondary">

            <form action="<?= base_url('order/book') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                <div class="row align-items-end g-3">
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Tiket</label>
                        <input type="number" name="quantity" class="form-control" min="1" max="<?= $event['quota'] ?>" value="1" required>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-pink w-100 fw-bold">Konfirmasi Pemesanan (Rp <?= number_format($event['price'], 0, ',', '.') ?> / tiket)</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>