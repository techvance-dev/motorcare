<div class="row justify-content-center"><div class="col-md-5">
<div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h4 mb-3">Masuk</h1>
<form method="post" action="<?= e(url('login')) ?>" novalidate><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Email</label>
    <input type="email" name="email" class="form-control<?= has_error('email') ?>" value="<?= e(old('email')) ?>" required autofocus>
    <?= error_html('email') ?></div>
  <div class="mb-3"><label class="form-label">Kata sandi</label>
    <input type="password" name="password" class="form-control" required></div>
  <button class="btn btn-primary w-100">Masuk</button>
</form>
<p class="small mt-3 mb-0">Belum punya akun? <a href="<?= e(url('register')) ?>">Daftar</a></p>
</div></div>

<?php if (!empty($demoAccounts)): ?>
<div class="card shadow-sm mt-3 border-warning"><div class="card-body p-3">
  <h2 class="h6 mb-2">Akun demo <span class="badge bg-warning text-dark">mode development</span></h2>
  <table class="table table-sm align-middle mb-1">
    <thead><tr><th>Email</th><th>Kata sandi</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($demoAccounts as $a): ?>
      <tr><td><code><?= e($a['email']) ?></code></td><td><code><?= e($a['password']) ?></code></td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-primary"
            data-fill-login data-email="<?= e($a['email']) ?>" data-password="<?= e($a['password']) ?>">Pakai</button></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="small text-muted">Tabel ini hanya tampil saat <code>APP_ENV=development</code>. Akun yang Anda daftarkan sendiri tidak ditampilkan karena kata sandinya disimpan ter-hash.</div>
</div></div>
<?php endif; ?>
</div></div>
