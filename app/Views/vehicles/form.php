<?php $isEdit = $vehicle !== null; $action = $isEdit ? 'vehicles/' . $vehicle['id'] . '/update' : 'vehicles'; ?>
<h1 class="h3 mb-3"><?= $isEdit ? 'Ubah kendaraan' : 'Tambah kendaraan' ?></h1>
<div class="card app-form-card" style="max-width:720px"><div class="card-body">
<form method="post" action="<?= e(url($action)) ?>" novalidate><?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-12"><label class="form-label">Nama kendaraan <small class="text-muted">(mis. Vario Harian)</small></label>
      <input name="name" class="form-control<?= has_error('name') ?>" value="<?= e(old('name', $vehicle['name'] ?? '')) ?>"><?= error_html('name') ?></div>
    <div class="col-md-6"><label class="form-label">Merek</label>
      <input name="brand" class="form-control<?= has_error('brand') ?>" value="<?= e(old('brand', $vehicle['brand'] ?? '')) ?>"><?= error_html('brand') ?></div>
    <div class="col-md-6"><label class="form-label">Model</label>
      <input name="model" class="form-control<?= has_error('model') ?>" value="<?= e(old('model', $vehicle['model'] ?? '')) ?>"><?= error_html('model') ?></div>
    <div class="col-md-4"><label class="form-label">Tahun</label>
      <input name="year" inputmode="numeric" class="form-control<?= has_error('year') ?>" value="<?= e(old('year', $vehicle['year'] ?? '')) ?>"><?= error_html('year') ?></div>
    <div class="col-md-4"><label class="form-label">Plat nomor <small class="text-muted">(opsional)</small></label>
      <input name="plate_number" class="form-control<?= has_error('plate_number') ?>" value="<?= e(old('plate_number', $vehicle['plate_number'] ?? '')) ?>"><?= error_html('plate_number') ?></div>
    <?php if (!$isEdit): ?>
    <div class="col-md-4"><label class="form-label">Kilometer saat ini</label>
      <input name="current_km" inputmode="numeric" class="form-control<?= has_error('current_km') ?>" value="<?= e(old('current_km', '0')) ?>"><?= error_html('current_km') ?></div>
    <?php endif; ?>
  </div>
  <div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-secondary" href="<?= e(url($isEdit ? 'vehicles/' . $vehicle['id'] : 'vehicles')) ?>">Batal</a>
  </div>
</form></div></div>
