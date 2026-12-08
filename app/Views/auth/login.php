<div class="auth-layout">
  <section class="auth-story">
    <a class="auth-brand" href="<?= e(url('')) ?>"><span class="brand-mark" aria-hidden="true">&#127949;</span> MotorCare</a>
    <p class="auth-eyebrow">Rawat rutin. Jalan lebih tenang.</p>
    <h1>Perjalanan lancar dimulai dari <span>perawatan tepat waktu.</span></h1>
    <p class="auth-intro">Simpan riwayat servis, pantau kilometer, dan tahu kapan kendaraan Anda perlu perhatian berikutnya.</p>
    <div class="auth-pills" aria-label="Fitur MotorCare">
      <span><i class="status-dot status-dot-safe"></i> Pantau kondisi</span>
      <span><i class="status-dot status-dot-reminder"></i> Ingat jadwal</span>
      <span><i class="status-dot status-dot-history"></i> Riwayat rapi</span>
    </div>
    <div class="auth-scene" aria-hidden="true">
      <span class="scene-orbit scene-orbit-one"></span>
      <span class="scene-orbit scene-orbit-two"></span>
      <span class="scene-road"></span>
      <span class="scene-glow"></span>
      <span class="scene-label">Setiap kilometer, lebih terencana.</span>
    </div>
  </section>

  <section class="auth-panel">
    <div class="auth-card">
      <div class="auth-card-heading">
        <p class="auth-eyebrow">Selamat datang kembali</p>
        <h2>Masuk ke akun Anda</h2>
        <p>Lanjutkan perjalanan perawatan kendaraan Anda.</p>
      </div>
      <form method="post" action="<?= e(url('login')) ?>" novalidate><?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="login-email">Email</label>
          <input id="login-email" type="email" name="email" class="form-control<?= has_error('email') ?>" value="<?= e(old('email')) ?>" autocomplete="username" placeholder="nama@email.com" required autofocus>
          <?= error_html('email') ?>
        </div>
        <div class="mb-4">
          <label class="form-label" for="login-password">Kata sandi</label>
          <input id="login-password" type="password" name="password" class="form-control" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
        </div>
        <button class="btn btn-primary w-100 auth-submit">Masuk <span aria-hidden="true">&rarr;</span></button>
      </form>
      <p class="auth-switch">Belum punya akun? <a href="<?= e(url('register')) ?>">Daftar sekarang</a></p>
    </div>

    <?php if (!empty($demoAccounts)): ?>
      <div class="demo-card">
        <div class="demo-heading">
          <h3>Akun demo</h3>
          <span class="badge rounded-pill text-bg-warning">Development</span>
        </div>
        <p class="demo-caption">Pilih akun untuk langsung masuk tanpa membuat akun baru.</p>
        <div class="demo-list">
          <?php foreach ($demoAccounts as $a): ?>
            <div class="demo-account">
              <div class="demo-identity">
                <strong><?= e($a['name']) ?></strong>
                <span><?= e($a['email']) ?></span>
                <small>Kata sandi: <code><?= e($a['password']) ?></code></small>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary"
                  data-fill-login data-email="<?= e($a['email']) ?>" data-password="<?= e($a['password']) ?>">Masuk</button>
            </div>
          <?php endforeach; ?>
        </div>
        <p class="demo-note">Akun demo hanya tampil di mode development.</p>
      </div>
    <?php endif; ?>
  </section>
</div>
