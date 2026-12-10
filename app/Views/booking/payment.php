<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #0284C7, #10B981);">
                <span class="badge bg-warning text-dark fw-semibold mb-2">Menunggu Pembayaran</span>
                <h4 class="fw-bold mb-1">Selesaikan Pembayaran</h4>
                <p class="small mb-0 opacity-90">Kode Booking: <strong><?= esc($booking['booking_code']) ?></strong></p>
            </div>

            <div class="card-body p-4">
                <div class="alert alert-warning d-flex align-items-center justify-content-between rounded-3 py-2 px-3 mb-4" id="payment-timer-alert">
                    <span class="small fw-semibold"><i class="bi bi-clock-history me-1"></i> Batas Waktu Bayar:</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-danger"><?= date('H:i:s', strtotime($booking['expired_at'])) ?> WIB</span>
                        <span class="badge bg-danger font-monospace px-2 py-1" id="countdown-timer" data-expired="<?= date('c', strtotime($booking['expired_at'])) ?>">--:--:-- left</span>
                    </div>
                </div>

                <!-- Ringkasan Pesanan -->
                <div class="bg-light rounded-3 p-3 mb-4">
                    <h6 class="fw-bold text-dark mb-2"><?= esc($booking['event_name']) ?></h6>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Kategori & Jumlah</span>
                        <span class="text-dark fw-semibold"><?= esc($booking['ticket_name']) ?> (x<?= $booking['quantity'] ?>)</span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Metode Pembayaran</span>
                        <span class="badge bg-info text-dark"><?= esc($booking['payment_method']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Biaya Admin</span>
                        <span>Rp <?= number_format($booking['admin_fee'], 0, ',', '.') ?></span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Total Tagihan</span>
                        <span class="fs-5 fw-bold" style="color: #EC4899;">Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?></span>
                    </div>
                </div>

                <!-- Simulasi Kode Pembayaran -->
                <div class="text-center border rounded-3 p-3 mb-4">
                    <?php if ($booking['payment_method'] === 'QRIS'): ?>
                        <p class="small text-muted mb-2">Scan QRIS di bawah ini untuk membayar:</p>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=<?= urlencode($booking['payment_reference']) ?>" alt="QRIS" class="img-fluid rounded border p-2 mb-2">
                    <?php else: ?>
                        <p class="small text-muted mb-1">Nomor Virtual Account / Referensi Pembayaran:</p>
                        <div class="fs-5 fw-bold text-primary tracking-wide py-2 bg-light rounded">
                            8808<?= preg_replace('/\D/', '', $booking['booking_code']) ?>
                        </div>
                    <?php endif; ?>
                    <div class="small text-muted mt-1">Ref: <?= esc($booking['payment_reference']) ?></div>
                </div>

                <!-- Tombol Aksi Simulasi -->
                <form action="<?= base_url('booking/confirm-payment') ?>" method="post" class="mb-2" id="confirm-payment-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                    <button type="submit" id="btn-confirm-payment" class="btn w-100 text-white fw-bold py-2 rounded-3" style="background-color: #10B981;">
                        <i class="bi bi-check-circle-fill me-1"></i> Simulasi Bayar Sekarang (Lunas)
                    </button>
                </form>

                <form action="<?= base_url('booking/cancel') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm rounded-3">
                        Batalkan Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const timerEl = document.getElementById('countdown-timer');
    const alertBox = document.getElementById('payment-timer-alert');
    const payBtn = document.getElementById('btn-confirm-payment');

    if (!timerEl) return;

    const expiredTime = new Date(timerEl.dataset.expired).getTime();

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = expiredTime - now;

        if (distance <= 0) {
            clearInterval(interval);
            timerEl.textContent = 'Waktu Habis';
            if (alertBox) {
                alertBox.classList.remove('alert-warning');
                alertBox.classList.add('alert-danger');
            }
            if (payBtn) {
                payBtn.disabled = true;
                payBtn.style.backgroundColor = '#9CA3AF';
                payBtn.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Batas Waktu Pembayaran Habis';
            }
            return;
        }

        const hours = Math.floor(distance / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        timerEl.textContent =
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0') + ' left';
    }

    updateCountdown();
    const interval = setInterval(updateCountdown, 1000);
});
</script>

<?= $this->endSection() ?>