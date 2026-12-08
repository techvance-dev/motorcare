<?php $id = $vehicle['id']; ?>
<h1 class="h3 mb-1">Kilometer</h1>
<p class="text-muted"><?= e($vehicle['name']) ?> &middot; saat ini <strong><?= e(format_km($vehicle['current_km'])) ?></strong></p>
<div class="row g-3">
<div class="col-md-5"><div class="card"><div class="card-body">
<form method="post" action="<?= e(url('vehicles/' . $id . '/odometer')) ?>" novalidate><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Kilometer aktual (odometer)</label>
    <input name="km" inputmode="numeric" class="form-control<?= has_error('km') ?>" value="<?= e(old('km', $vehicle['current_km'])) ?>"><?= error_html('km') ?></div>
  <div class="mb-3"><label class="form-label">Alasan <small class="text-muted">(wajib jika nilai lebih kecil / koreksi)</small></label>
    <input name="reason" class="form-control<?= has_error('reason') ?>" value="<?= e(old('reason')) ?>"><?= error_html('reason') ?></div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-outline-secondary" href="<?= e(url('vehicles/' . $id)) ?>">Kembali</a>
</form></div></div></div>
<div class="col-md-7"><div class="card"><div class="card-header">Riwayat odometer</div>
<div class="table-responsive"><table class="table table-sm mb-0">
<thead><tr><th>Waktu</th><th>Sebelum</th><th>Sesudah</th><th>Sumber</th><th>Alasan</th></tr></thead><tbody>
<?php foreach ($history as $o): ?>
<tr><td class="small"><?= e(format_datetime($o['recorded_at'])) ?></td>
<td><?= $o['previous_km'] === null ? '-' : e(format_km($o['previous_km'])) ?></td>
<td><?= e(format_km($o['new_km'])) ?></td><td><?= e($o['source']) ?></td><td class="small"><?= e($o['reason'] ?? '') ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></div></div>
</div>
