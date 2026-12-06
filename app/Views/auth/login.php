<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="glass-card p-4 shadow">
            <h3 class="text-center fw-bold mb-4">Sign In ke <span style="color:#ec4899;">TIKETIN</span></h3>
            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="customer@tiketin.test" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-pink w-100 fw-semibold">Sign In</button>
            </form>
            <p class="text-center mt-3 mb-0 small">Belum punya akun? <a href="<?= base_url('register') ?>" style="color:#10b981;">Daftar sekarang</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>