<?php $isEdit = $type !== null; ?>
<h1 class="h3 mb-3"><?= $isEdit ? 'Ubah jenis perawatan' : 'Tambah jenis perawatan' ?></h1>
<div class="card app-form-card" style="max-width:640px"><div class="card-body">
<form method="post" action="<?= e(url($isEdit ? 'maintenance-types/' . $type['id'] . '/update' : 'maintenance-types')) ?>" novalidate><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Nama</label>
    <input name="name" class="form-control<?= has_error('name') ?>" value="<?= e(old('name', $type['name'] ?? '')) ?>"><?= error_html('name') ?></div>
  <div class="mb-3"><label class="form-label">Deskripsi</label>
    <input name="description" class="form-control<?= has_error('description') ?>" value="<?= e(old('description', $type['description'] ?? '')) ?>"><?= error_html('description') ?></div>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Interval acuan (km)</label>
      <input name="interval_km" inputmode="numeric" class="form-control<?= has_error('interval_km') ?>" value="<?= e(old('interval_km', $type['default_interval_km'] ?? '')) ?>"><?= error_html('interval_km') ?></div>
    <div class="col-md-6"><label class="form-label">Interval acuan (bulan)</label>
      <input name="interval_months" inputmode="numeric" class="form-control" value="<?= e(old('interval_months', $type['default_interval_months'] ?? '')) ?>"></div>
  </div>
  <div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Simpan</button>
  <a class="btn btn-outline-secondary" href="<?= e(url('maintenance-types')) ?>">Batal</a></div>
</form></div></div>
