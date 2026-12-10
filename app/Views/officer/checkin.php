<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Panel Scanner & Input Kode Tiket -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header text-white py-3 rounded-top-4" style="background: linear-gradient(135deg, #0284C7, #10B981);">
                <h5 class="mb-0 fw-bold"><i class="bi bi-qr-code-scan me-2"></i>Validasi QR</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('officer/checkin/validate') ?>" method="post" id="checkinForm">
                    <?= csrf_field() ?>
                    <label class="form-label fw-semibold">Kode Tiket / QR Token</label>
                    <div class="input-group mb-3">
                        <input type="text" name="ticket_code" id="ticket_code" class="form-control form-control-lg" placeholder="Contoh: ETIX-XXXXXX-1" autofocus required>
                        <button type="submit" class="btn text-white fw-bold px-4" style="background-color: #10B981;">
                            Validasi
                        </button>
                    </div>
                </form>

                <hr>
                <div class="text-center">
                    <button type="button" id="btnStartCamera" class="btn btn-outline-primary btn-sm mb-3">
                        <i class="bi bi-camera-video me-1"></i> Scan Menggunakan Kamera
                    </button>
                    <div id="reader" style="width: 100%; display: none;" class="rounded overflow-hidden border"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Check-In Terbaru -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-list-check me-2 text-success"></i>Riwayat Check-In Terbaru</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Kode Tiket</th>
                                <th>Peserta</th>
                                <th>Acara & Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentCheckins)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data check-in.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentCheckins as $ci): ?>
                                    <tr>
                                        <td class="small"><?= date('d M H:i:s', strtotime($ci['checkin_time'])) ?></td>
                                        <td><span class="badge bg-dark"><?= esc($ci['ticket_code']) ?></span></td>
                                        <td class="fw-semibold"><?= esc($ci['attendee_name']) ?></td>
                                        <td class="small">
                                            <?= esc($ci['event_name']) ?><br>
                                            <span class="text-muted"><?= esc($ci['ticket_name']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Library Scan QR Kamera Ringan -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
document.getElementById('btnStartCamera').addEventListener('click', function () {
    const readerDiv = document.getElementById('reader');
    readerDiv.style.display = 'block';
    this.style.display = 'none';

    const html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 220, height: 220 } },
        (decodedText) => {
            document.getElementById('ticket_code').value = decodedText;
            html5QrCode.stop();
            document.getElementById('checkinForm').submit();
        }
    ).catch(err => {
        alert("Kamera tidak dapat diakses: " + err);
    });
});
</script>

<?= $this->endSection() ?>