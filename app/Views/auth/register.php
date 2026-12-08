<div class="auth-layout auth-layout-register">
  <section class="auth-story">
    <a class="auth-brand" href="<?= e(url('')) ?>"><span class="brand-mark" aria-hidden="true">&#127949;</span> MotorCare</a>
    <p class="auth-eyebrow">Mulai perjalanan yang lebih terawat</p>
    <h1>Satu tempat untuk menjaga <span>kendaraan tetap siap jalan.</span></h1>
    <p class="auth-intro">Buat akun untuk mengatur kendaraan, mencatat servis, dan memantau jadwal perawatan berikutnya.</p>
    <div class="auth-pills" aria-label="Manfaat MotorCare">
      <span><i class="status-dot status-dot-safe"></i> Semua kendaraan</span>
      <span><i class="status-dot status-dot-reminder"></i> Jadwal terpantau</span>
    </div>
    <div class="auth-scene" aria-hidden="true">
      <span class="scene-orbit scene-orbit-one"></span>
      <span class="scene-orbit scene-orbit-two"></span>
      <span class="scene-road"></span>
      <span class="scene-glow"></span>
      <span class="scene-label">Lebih siap di setiap perjalanan.</span>
    </div>
  </section>
  <section class="auth-panel">
    <div class="auth-card">
      <div class="auth-card-heading">
        <p class="auth-eyebrow">Akun baru</p>
        <h2>Daftar MotorCare</h2>
        <p>Isi detail berikut untuk memulai.</p>
      </div>
      <form method="post" action="<?= e(url('register')) ?>" novalidate><?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="register-name">Nama</label>
          <input id="register-name" name="name" class="form-control<?= has_error('name') ?>" value="<?= e(old('name')) ?>" autocomplete="name" placeholder="Nama lengkap" required>
          <?= error_html('name') ?>
        </div>
        <div class="mb-3">
          <label class="form-label" for="register-email">Email</label>
          <input id="register-email" type="email" name="email" class="form-control<?= has_error('email') ?>" value="<?= e(old('email')) ?>" autocomplete="email" placeholder="nama@email.com" required>
          <?= error_html('email') ?>
        </div>
        <div class="mb-3">
          <label class="form-label" for="register-password">Kata sandi <span class="form-hint">(min. 8 karakter)</span></label>
          <input id="register-password" type="password" name="password" class="form-control<?= has_error('password') ?>" autocomplete="new-password" placeholder="Buat kata sandi" required>
          <?= error_html('password') ?>
        </div>
        <div class="mb-4">
          <label class="form-label" for="register-password-confirm">Ulangi kata sandi</label>
          <input id="register-password-confirm" type="password" name="password_confirm" class="form-control<?= has_error('password_confirm') ?>" autocomplete="new-password" placeholder="Masukkan kembali kata sandi" required>
          <?= error_html('password_confirm') ?>
        </div>
        <button class="btn btn-primary w-100 auth-submit">Buat akun <span aria-hidden="true">&rarr;</span></button>
      </form>
      <p class="auth-switch">Sudah punya akun? <a href="<?= e(url('login')) ?>">Masuk</a></p>
    </div>
  </section>
</div>
