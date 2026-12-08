<h1 class="h3 mb-3">Laporan</h1>
<div class="list-group">
<?php foreach ($vehicles as $v): ?>
  <a class="list-group-item list-group-item-action" href="<?= e(url('reports/vehicles/' . $v['id'])) ?>">
    <?= e($v['name']) ?> <small class="text-muted"><?= e($v['brand'] . ' ' . $v['model']) ?></small></a>
<?php endforeach; ?>
<?php if (!$vehicles): ?><div class="list-group-item text-muted">Belum ada kendaraan.</div><?php endif; ?>
</div>
