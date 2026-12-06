<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Kelola Acara & Tiket (Admin)</h2>
    <a href="<?= base_url('admin/events/create') ?>" class="btn btn-pink fw-semibold">+ Tambah Acara Baru</a>
</div>

<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
            <thead>
                <tr>
                    <th>Nama Acara</th>
                    <th>Kategori</th>
                    <th>Jadwal & Venue</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $e): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($e['event_name']) ?></td>
                    <td><span class="badge" style="background-color:#10b981;"><?= esc($e['category_name']) ?></span></td>
                    <td><?= date('d M Y', strtotime($e['event_date'])) ?> (<?= substr($e['start_time'], 0, 5) ?>)<br><small class="opacity-75"><?= esc($e['venue']) ?></small></td>
                    <td><span class="badge bg-info text-dark"><?= strtoupper($e['status']) ?></span></td>
                    <td>
                        <a href="<?= base_url('admin/events/' . $e['id'] . '/tickets') ?>" class="btn btn-sm btn-green">Kategori Tiket</a>
                        <a href="<?= base_url('admin/events/edit/' . $e['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= base_url('admin/events/delete/' . $e['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus acara ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>