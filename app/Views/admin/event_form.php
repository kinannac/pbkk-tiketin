<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $isEdit = isset($event); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="glass-card p-4">
            <h3 class="fw-bold mb-4"><?= $isEdit ? 'Edit Data Acara' : 'Buat Acara Baru' ?></h3>
            <form action="<?= $isEdit ? base_url('admin/events/update/' . $event['id']) : base_url('admin/events/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama Acara</label>
                    <input type="text" name="event_name" class="form-control" value="<?= $isEdit ? esc($event['event_name']) : '' ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kategori Acara</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" class="text-dark" <?= ($isEdit && $event['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= esc($cat['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Publikasi</label>
                        <select name="status" class="form-select">
                            <?php foreach (['published', 'draft', 'archived', 'cancelled'] as $st): ?>
                                <option value="<?= $st ?>" class="text-dark" <?= ($isEdit && $event['status'] === $st) ? 'selected' : '' ?>><?= strtoupper($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Acara</label>
                        <input type="date" name="event_date" class="form-control" value="<?= $isEdit ? esc($event['event_date']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="start_time" class="form-control" value="<?= $isEdit ? esc($event['start_time']) : '18:00' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="end_time" class="form-control" value="<?= $isEdit ? esc($event['end_time']) : '22:00' ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Venue / Gedung</label>
                    <input type="text" name="venue" class="form-control" value="<?= $isEdit ? esc($event['venue']) : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="form-control" required><?= $isEdit ? esc($event['address']) : '' ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi Acara</label>
                    <textarea name="description" rows="3" class="form-control"><?= $isEdit ? esc($event['description']) : '' ?></textarea>
                </div>

                <?php if (!$isEdit): ?>
                <hr class="border-secondary my-4">
                <h5 class="fw-bold mb-3" style="color:#10b981;">Kategori Tiket Awal (Opsional, bisa ditambah lagi nanti)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Nama Tiket (mis. Regular)</label>
                        <input type="text" name="ticket_name" class="form-control" placeholder="Regular">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" placeholder="150000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kuota</label>
                        <input type="number" name="quota" class="form-control" placeholder="100">
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-pink px-4">Simpan Acara</button>
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>