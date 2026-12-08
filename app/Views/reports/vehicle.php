<div class="d-flex justify-content-between align-items-center mb-3 no-print">
  <h1 class="h3 mb-0">Laporan riwayat servis</h1>
  <button type="button" class="btn btn-outline-secondary" data-print>Cetak</button>
</div>
<form method="get" class="row g-2 mb-3 no-print">
  <div class="col-auto"><label class="form-label small mb-0">Dari</label><input type="date" name="from" class="form-control" value="<?= e($from ?? '') ?>"></div>
  <div class="col-auto"><label class="form-label small mb-0">Sampai</label><input type="date" name="to" class="form-control" value="<?= e($to ?? '') ?>"></div>
  <div class="col-auto align-self-end"><button class="btn btn-primary">Terapkan</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('reports/vehicles/' . $vehicle['id'])) ?>">Reset</a></div>
</form>

<div class="card"><div class="card-body">
  <h2 class="h5 mb-0">MotorCare &mdash; <?= e($vehicle['name']) ?></h2>
  <p class="text-muted mb-2"><?= e($vehicle['brand'] . ' ' . $vehicle['model'] . ' (' . $vehicle['year'] . ')') ?>
    <?= $vehicle['plate_number'] ? ' &middot; ' . e($vehicle['plate_number']) : '' ?> &middot; Kilometer: <?= e(format_km($vehicle['current_km'])) ?></p>
  <p class="small mb-3">Periode: <?= $from ? e(format_date($from)) : 'awal' ?> s.d. <?= $to ? e(format_date($to)) : 'sekarang' ?>
     &middot; Dicetak: <?= e(date('d/m/Y H:i')) ?></p>
  <div class="row g-3 mb-3">
    <div class="col-6"><div class="border rounded p-2"><div class="small text-muted">Jumlah servis</div><div class="h5 mb-0"><?= (int) $summary['total'] ?></div></div></div>
    <div class="col-6"><div class="border rounded p-2"><div class="small text-muted">Total biaya</div><div class="h5 mb-0"><?= e(format_rupiah($summary['total_cost'])) ?></div></div></div>
  </div>
  <div class="table-responsive"><table class="table table-sm table-bordered mb-0">
  <thead><tr><th>Tanggal</th><th>Perawatan</th><th>Kilometer</th><th>Biaya</th><th>Bengkel / Catatan</th></tr></thead><tbody>
  <?php foreach ($services as $s): ?>
    <tr><td><?= e(format_date($s['service_date'])) ?></td><td><?= e($s['type_name']) ?></td>
    <td><?= e(format_km($s['odometer_km'])) ?></td><td><?= e(format_rupiah($s['cost'])) ?></td>
    <td class="small"><?= e(trim(($s['workshop'] ?? '') . ' ' . ($s['notes'] ?? ''))) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$services): ?><tr><td colspan="5" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr><?php endif; ?>
  </tbody></table></div>
</div></div>
