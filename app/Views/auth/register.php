<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="glass-card p-4 shadow">
            <h3 class="text-center fw-bold mb-4">Buat Akun Customer</h3>
            <form action="<?= base_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor HP / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxxx" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-green w-100 fw-semibold">Sign Up</button>
            </form>
            <p class="text-center mt-3 mb-0 small">Sudah punya akun? <a href="<?= base_url('login') ?>" style="color:#ec4899;">Sign In</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>