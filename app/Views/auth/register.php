<div class="row justify-content-center"><div class="col-md-6">
<div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h4 mb-3">Daftar akun</h1>
<form method="post" action="<?= e(url('register')) ?>" novalidate><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Nama</label>
    <input name="name" class="form-control<?= has_error('name') ?>" value="<?= e(old('name')) ?>" required><?= error_html('name') ?></div>
  <div class="mb-3"><label class="form-label">Email</label>
    <input type="email" name="email" class="form-control<?= has_error('email') ?>" value="<?= e(old('email')) ?>" required><?= error_html('email') ?></div>
  <div class="mb-3"><label class="form-label">Kata sandi (min. 8 karakter)</label>
    <input type="password" name="password" class="form-control<?= has_error('password') ?>" required><?= error_html('password') ?></div>
  <div class="mb-3"><label class="form-label">Ulangi kata sandi</label>
    <input type="password" name="password_confirm" class="form-control<?= has_error('password_confirm') ?>" required><?= error_html('password_confirm') ?></div>
  <button class="btn btn-primary w-100">Daftar</button>
</form>
<p class="small mt-3 mb-0">Sudah punya akun? <a href="<?= e(url('login')) ?>">Masuk</a></p>
</div></div></div></div>
