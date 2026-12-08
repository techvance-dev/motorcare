<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Jenis perawatan</h1>
  <a class="btn btn-primary" href="<?= e(url('maintenance-types/create')) ?>">+ Jenis baru</a>
</div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Nama</th><th>Interval acuan</th><th>Sumber</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($types as $t): ?>
<tr>
  <td><?= e($t['name']) ?><br><small class="text-muted"><?= e($t['description'] ?? '') ?></small></td>
  <td class="small"><?= $t['default_interval_km'] ? e(format_km($t['default_interval_km'])) : '-' ?> / <?= $t['default_interval_months'] ? (int) $t['default_interval_months'] . ' bln' : '-' ?></td>
  <td><?= $t['user_id'] === null ? '<span class="badge bg-info text-dark">Bawaan</span>' : '<span class="badge bg-primary">Buatan Anda</span>' ?></td>
  <td><?= $t['is_active'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
  <td class="text-end">
  <?php if ($t['user_id'] !== null): ?>
    <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('maintenance-types/' . $t['id'] . '/edit')) ?>">Ubah</a>
    <form method="post" action="<?= e(url('maintenance-types/' . $t['id'] . '/toggle')) ?>" class="d-inline"><?= csrf_field() ?>
      <button class="btn btn-sm btn-outline-secondary"><?= $t['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
  <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
<p class="small text-muted mt-2">Interval acuan dipakai sebagai nilai awal. Interval sebenarnya diatur per kendaraan.</p>
