<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Kendaraan</h1>
  <a href="<?= e(url('vehicles/create')) ?>" class="btn btn-primary">+ Tambah kendaraan</a>
</div>
<div class="card mb-4"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Nama</th><th>Merek / Model</th><th>Tahun</th><th>Plat</th><th class="text-end">Kilometer</th><th></th></tr></thead>
<tbody>
<?php foreach ($vehicles as $v): ?>
<tr>
  <td><a href="<?= e(url('vehicles/' . $v['id'])) ?>" class="fw-semibold text-decoration-none"><?= e($v['name']) ?></a></td>
  <td><?= e($v['brand'] . ' ' . $v['model']) ?></td><td><?= e($v['year']) ?></td><td><?= e($v['plate_number'] ?? '-') ?></td>
  <td class="text-end"><?= e(format_km($v['current_km'])) ?></td>
  <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('vehicles/' . $v['id'])) ?>">Detail</a></td>
</tr>
<?php endforeach; ?>
<?php if (!$vehicles): ?><tr><td colspan="6" class="text-muted text-center py-4">Belum ada kendaraan aktif.</td></tr><?php endif; ?>
</tbody></table></div></div>

<?php if ($archived): ?>
<h2 class="h6 text-muted">Diarsipkan</h2>
<ul class="list-group">
<?php foreach ($archived as $v): ?>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    <span><?= e($v['name']) ?> <small class="text-muted"><?= e($v['brand'] . ' ' . $v['model']) ?></small></span>
    <form method="post" action="<?= e(url('vehicles/' . $v['id'] . '/archive')) ?>" class="m-0"><?= csrf_field() ?>
      <button class="btn btn-sm btn-outline-primary">Aktifkan kembali</button></form>
  </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
