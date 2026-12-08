<?php $id = $vehicle['id']; ?>
<h1 class="h3 mb-1">Catat servis</h1>
<p class="text-muted"><?= e($vehicle['name']) ?> &middot; km saat ini <?= e(format_km($vehicle['current_km'])) ?></p>
<div class="card app-form-card" style="max-width:720px"><div class="card-body">
<form method="post" action="<?= e(url('vehicles/' . $id . '/services')) ?>" novalidate><?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-12"><label class="form-label">Jenis perawatan <small class="text-muted">(satu catatan = satu jenis)</small></label>
      <select name="maintenance_type_id" class="form-select<?= has_error('maintenance_type_id') ?>">
        <option value="">-- pilih --</option>
        <?php foreach ($types as $t): ?>
          <option value="<?= (int) $t['id'] ?>" <?= (string) old('maintenance_type_id') === (string) $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
        <?php endforeach; ?>
      </select><?= error_html('maintenance_type_id') ?></div>
    <div class="col-md-6"><label class="form-label">Tanggal servis</label>
      <input type="date" name="service_date" max="<?= e(date('Y-m-d')) ?>" class="form-control<?= has_error('service_date') ?>" value="<?= e(old('service_date', date('Y-m-d'))) ?>"><?= error_html('service_date') ?></div>
    <div class="col-md-6"><label class="form-label">Kilometer saat servis</label>
      <input name="odometer_km" inputmode="numeric" class="form-control<?= has_error('odometer_km') ?>" value="<?= e(old('odometer_km', $vehicle['current_km'])) ?>"><?= error_html('odometer_km') ?></div>
    <div class="col-md-6"><label class="form-label">Biaya (Rp) <small class="text-muted">(opsional)</small></label>
      <input name="cost" inputmode="numeric" class="form-control<?= has_error('cost') ?>" value="<?= e(old('cost')) ?>"><?= error_html('cost') ?></div>
    <div class="col-md-6"><label class="form-label">Bengkel <small class="text-muted">(opsional)</small></label>
      <input name="workshop" class="form-control<?= has_error('workshop') ?>" value="<?= e(old('workshop')) ?>"><?= error_html('workshop') ?></div>
    <div class="col-12"><label class="form-label">Catatan <small class="text-muted">(opsional)</small></label>
      <textarea name="notes" rows="3" class="form-control<?= has_error('notes') ?>"><?= e(old('notes')) ?></textarea><?= error_html('notes') ?></div>
  </div>
  <p class="small text-muted mt-3 mb-0">Jika kilometer servis lebih besar dari odometer saat ini, odometer kendaraan ikut diperbarui.</p>
  <div class="mt-3 d-flex gap-2"><button class="btn btn-primary">Simpan</button>
  <a class="btn btn-outline-secondary" href="<?= e(url('vehicles/' . $id)) ?>">Batal</a></div>
</form></div></div>
