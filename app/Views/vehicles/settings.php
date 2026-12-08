<?php $id = $vehicle['id']; $hasOld = !empty($_SESSION['_old_now']); ?>
<h1 class="h3 mb-1">Interval perawatan</h1>
<p class="text-muted"><?= e($vehicle['name']) ?> &mdash; berlaku untuk kendaraan ini saja. Isi km, bulan, atau keduanya (yang tercapai lebih dulu menentukan jatuh tempo). Sesuaikan dengan buku manual.</p>
<form method="post" action="<?= e(url('vehicles/' . $id . '/settings')) ?>" novalidate><?= csrf_field() ?>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Aktif</th><th>Perawatan</th><th style="width:170px">Interval (km)</th><th style="width:170px">Interval (bulan)</th></tr></thead><tbody>
<?php foreach ($settings as $s): $t = (int) $s['type_id']; $k = 'row_' . $t; ?>
<tr>
  <td><input type="checkbox" class="form-check-input" name="active[<?= $t ?>]" value="1"
      <?= ($hasOld ? isset($_SESSION['_old_now']['active'][$t]) : (int) $s['is_active']) ? 'checked' : '' ?>></td>
  <td><?= e($s['type_name']) ?><?php if (error_for($k)): ?><div class="text-danger small"><?= e(error_for($k)) ?></div><?php endif; ?></td>
  <td><input name="interval_km[<?= $t ?>]" inputmode="numeric" class="form-control form-control-sm" value="<?= e($_SESSION['_old_now']['interval_km'][$t] ?? $s['interval_km'] ?? '') ?>"></td>
  <td><input name="interval_months[<?= $t ?>]" inputmode="numeric" class="form-control form-control-sm" value="<?= e($_SESSION['_old_now']['interval_months'][$t] ?? $s['interval_months'] ?? '') ?>"></td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
<div class="mt-3 d-flex gap-2"><button class="btn btn-primary">Simpan</button>
<a class="btn btn-outline-secondary" href="<?= e(url('vehicles/' . $id)) ?>">Batal</a></div>
</form>
