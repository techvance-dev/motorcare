<?php $id = $vehicle['id']; ?>
<div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
  <div>
    <h1 class="h3 mb-0"><?= e($vehicle['name']) ?></h1>
    <div class="text-muted"><?= e($vehicle['brand'] . ' ' . $vehicle['model'] . ' (' . $vehicle['year'] . ')') ?>
      <?php if ($vehicle['plate_number']): ?> &middot; <?= e($vehicle['plate_number']) ?><?php endif; ?>
      <?php if ($vehicle['is_archived']): ?> <span class="badge bg-secondary">Diarsipkan</span><?php endif; ?></div>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a class="btn btn-primary" href="<?= e(url('vehicles/' . $id . '/services/create')) ?>">Catat servis</a>
    <a class="btn btn-outline-primary" href="<?= e(url('vehicles/' . $id . '/odometer')) ?>">Update km</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('vehicles/' . $id . '/settings')) ?>">Interval</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('vehicles/' . $id . '/edit')) ?>">Ubah</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('reports/vehicles/' . $id)) ?>">Laporan</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8"><div class="card"><div class="card-header">Status perawatan</div><div class="card-body">
    <p class="mb-2">Kilometer aktual: <strong><?= e(format_km($vehicle['current_km'])) ?></strong></p>
    <?php require __DIR__ . '/../dashboard/_status_table.php'; ?>
  </div></div></div>
  <div class="col-lg-4">
    <div class="card mb-3"><div class="card-header d-flex justify-content-between">Servis terakhir
      <a class="small" href="<?= e(url('vehicles/' . $id . '/services')) ?>">Semua</a></div>
      <ul class="list-group list-group-flush">
      <?php foreach ($services as $s): ?>
        <li class="list-group-item small"><strong><?= e($s['type_name']) ?></strong><br>
          <?= e(format_date($s['service_date'])) ?> &middot; <?= e(format_km($s['odometer_km'])) ?></li>
      <?php endforeach; ?>
      <?php if (!$services): ?><li class="list-group-item small text-muted">Belum ada servis.</li><?php endif; ?>
      </ul></div>
    <div class="card"><div class="card-header d-flex justify-content-between">Riwayat kilometer
      <a class="small" href="<?= e(url('vehicles/' . $id . '/odometer')) ?>">Semua</a></div>
      <ul class="list-group list-group-flush">
      <?php foreach ($odometer as $o): ?>
        <li class="list-group-item small"><?= e(format_km($o['new_km'])) ?>
          <span class="text-muted">&middot; <?= e(format_datetime($o['recorded_at'])) ?> (<?= e($o['source']) ?>)</span></li>
      <?php endforeach; ?>
      </ul></div>
  </div>
</div>

<form method="post" action="<?= e(url('vehicles/' . $id . '/archive')) ?>" class="mt-4 no-print"
      data-confirm="<?= $vehicle['is_archived'] ? 'Aktifkan kembali kendaraan ini?' : 'Arsipkan kendaraan ini? Riwayat tetap tersimpan.' ?>"><?= csrf_field() ?>
  <button class="btn btn-sm btn-outline-danger"><?= $vehicle['is_archived'] ? 'Aktifkan kembali' : 'Arsipkan kendaraan' ?></button>
</form>
