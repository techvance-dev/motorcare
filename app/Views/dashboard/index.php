<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Dashboard</h1>
  <a href="<?= e(url('vehicles/create')) ?>" class="btn btn-primary">+ Tambah kendaraan</a>
</div>

<?php if (!$cards): ?>
  <div class="card"><div class="card-body text-center py-5">
    <p class="lead">Belum ada kendaraan.</p>
    <a href="<?= e(url('vehicles/create')) ?>" class="btn btn-primary">Tambah kendaraan pertama</a>
  </div></div>
<?php else: ?>

<?php if ($alerts): ?>
  <div class="card border-danger mb-4"><div class="card-header bg-danger text-white">Pengingat perawatan</div>
  <ul class="list-group list-group-flush">
    <?php foreach ($alerts as $a): $r = $a['row']; ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span><strong><?= e($a['vehicle']['name']) ?></strong> &mdash; <?= e($r['type_name']) ?>
          <small class="text-muted">
            <?php if ($r['trigger'] === 'km' && $r['remaining_km'] !== null): ?>
              (<?= $r['remaining_km'] < 0 ? 'lewat ' . e(format_km(-$r['remaining_km'])) : 'sisa ' . e(format_km($r['remaining_km'])) ?>)
            <?php elseif ($r['remaining_days'] !== null): ?>
              (<?= $r['remaining_days'] < 0 ? 'lewat ' . (int) -$r['remaining_days'] . ' hari' : 'sisa ' . (int) $r['remaining_days'] . ' hari' ?>)
            <?php endif; ?>
          </small></span>
        <?= status_badge($r['status']) ?>
      </li>
    <?php endforeach; ?>
  </ul></div>
<?php else: ?>
  <div class="alert alert-success">Semua perawatan yang terhitung masih aman.</div>
<?php endif; ?>

<div class="row g-3">
<?php foreach ($cards as $c): $v = $c['vehicle']; ?>
  <div class="col-lg-6"><div class="card h-100 shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <a class="fw-semibold text-decoration-none" href="<?= e(url('vehicles/' . $v['id'])) ?>"><?= e($v['name']) ?></a>
      <?= status_badge($c['worst']) ?>
    </div>
    <div class="card-body">
      <p class="small text-muted mb-2"><?= e($v['brand'] . ' ' . $v['model'] . ' (' . $v['year'] . ')') ?> &middot; <strong><?= e(format_km($v['current_km'])) ?></strong></p>
      <?php $rows = $c['rows']; require __DIR__ . '/_status_table.php'; ?>
    </div>
    <div class="card-footer d-flex gap-2 no-print">
      <a class="btn btn-sm btn-outline-primary" href="<?= e(url('vehicles/' . $v['id'] . '/odometer')) ?>">Update km</a>
      <a class="btn btn-sm btn-outline-success" href="<?= e(url('vehicles/' . $v['id'] . '/services/create')) ?>">Catat servis</a>
    </div>
  </div></div>
<?php endforeach; ?>
</div>
<?php endif; ?>
