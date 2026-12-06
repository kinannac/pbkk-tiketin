<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Kelola Kategori Tiket: <?= esc($event['event_name']) ?></h3>
        <small class="text-light opacity-75">Tambahkan jenis tiket seperti Early Bird, Regular, atau VIP</small>
    </div>
    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-light btn-sm">← Kembali ke Daftar Acara</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-3">Tambah Jenis Tiket</h5>
            <form action="<?= base_url('admin/events/' . $event['id'] . '/tickets/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama Kategori Tiket</label>
                    <input type="text" name="ticket_name" class="form-control" placeholder="Contoh: VIP / Early Bird" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kuota Tiket</label>
                    <input type="number" name="quota" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Maksimal per Order</label>
                    <input type="number" name="max_per_order" class="form-control" value="5" required>
                </div>
                <button type="submit" class="btn btn-pink w-100">Simpan Tiket</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-3">Daftar Kategori Tiket Tersedia</h5>
            <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                <thead>
                    <tr>
                        <th>Nama Tiket</th>
                        <th>Harga</th>
                        <th>Kuota / Terjual</th>
                        <th>Maks/Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($t['ticket_name']) ?></td>
                        <td>Rp <?= number_format($t['price'], 0, ',', '.') ?></td>
                        <td><?= esc($t['quota']) ?> / <span class="text-success"><?= esc($t['sold_qty']) ?> terjual</span></td>
                        <td><?= esc($t['max_per_order']) ?></td>
                        <td>
                            <a href="<?= base_url('admin/tickets/delete/' . $t['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kategori tiket ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>