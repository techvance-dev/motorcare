<h1 class="h3 mb-3">Profil</h1>
<div class="row g-3">
<div class="col-md-6"><div class="card"><div class="card-body">
<h2 class="h6">Data akun</h2>
<form method="post" action="<?= e(url('profile')) ?>" novalidate><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Nama</label>
    <input name="name" class="form-control<?= has_error('name') ?>" value="<?= e(old('name', $user['name'])) ?>"><?= error_html('name') ?></div>
  <div class="mb-3"><label class="form-label">Email</label>
    <input type="email" name="email" class="form-control<?= has_error('email') ?>" value="<?= e(old('email', $user['email'])) ?>"><?= error_html('email') ?></div>
  <button class="btn btn-primary">Simpan</button>
</form></div></div></div>
<div class="col-md-6"><div class="card"><div class="card-body">
<h2 class="h6">Ubah kata sandi</h2>
<form method="post" action="<?= e(url('profile/password')) ?>" novalidate><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Kata sandi saat ini</label>
    <input type="password" name="current_password" class="form-control<?= has_error('current_password') ?>"><?= error_html('current_password') ?></div>
  <div class="mb-3"><label class="form-label">Kata sandi baru</label>
    <input type="password" name="new_password" class="form-control<?= has_error('new_password') ?>"><?= error_html('new_password') ?></div>
  <div class="mb-3"><label class="form-label">Ulangi kata sandi baru</label>
    <input type="password" name="new_password_confirm" class="form-control<?= has_error('new_password_confirm') ?>"><?= error_html('new_password_confirm') ?></div>
  <button class="btn btn-primary">Ubah kata sandi</button>
</form></div></div></div>
</div>
