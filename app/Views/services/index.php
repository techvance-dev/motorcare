<?php $id = $vehicle['id']; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Riwayat servis <small class="text-muted fs-6"><?= e($vehicle['name']) ?></small></h1>
  <a class="btn btn-primary" href="<?= e(url('vehicles/' . $id . '/services/create')) ?>">+ Catat servis</a>
</div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Tanggal</th><th>Perawatan</th><th>Kilometer</th><th>Biaya</th><th>Bengkel / Catatan</th><th></th></tr></thead><tbody>
<?php foreach ($services as $s): ?>
<tr class="<?= $s['is_archived'] ? 'text-muted' : '' ?>">
  <td><?= e(format_date($s['service_date'])) ?></td>
  <td><?= e($s['type_name']) ?><?= $s['is_archived'] ? ' <span class="badge bg-secondary">Arsip</span>' : '' ?></td>
  <td><?= e(format_km($s['odometer_km'])) ?></td><td><?= e(format_rupiah($s['cost'])) ?></td>
  <td class="small"><?= e($s['workshop'] ?? '') ?><?= $s['notes'] ? '<br><span class="text-muted">' . e($s['notes']) . '</span>' : '' ?></td>
  <td class="text-end"><form method="post" action="<?= e(url('vehicles/' . $id . '/services/' . $s['id'] . '/archive')) ?>" class="m-0"
        data-confirm="<?= $s['is_archived'] ? 'Pulihkan catatan ini?' : 'Arsipkan catatan ini? Catatan tidak lagi dihitung dalam jadwal.' ?>"><?= csrf_field() ?>
    <button class="btn btn-sm btn-outline-secondary"><?= $s['is_archived'] ? 'Pulihkan' : 'Arsipkan' ?></button></form></td>
</tr>
<?php endforeach; ?>
<?php if (!$services): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada catatan servis.</td></tr><?php endif; ?>
</tbody></table></div></div>
<a class="btn btn-link mt-2" href="<?= e(url('vehicles/' . $id)) ?>">&laquo; Kembali</a>
