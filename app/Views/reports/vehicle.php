<div class="d-flex justify-content-between align-items-end mb-3 no-print">
  <div>
    <h1 class="h3 mb-1">Laporan riwayat servis</h1>
    <p class="page-subtitle mb-0"><?= e($vehicle['name']) ?> &middot; <?= e($vehicle['brand'] . ' ' . $vehicle['model']) ?></p>
  </div>
  <button type="button" class="btn btn-outline-secondary" data-print>Cetak</button>
</div>
<form method="get" class="row g-2 mb-3 no-print report-filter">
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
  <div class="row row-cols-2 row-cols-xl-4 g-2 mb-3 report-detail-kpis">
    <div class="col"><div class="report-detail-kpi"><span>Jumlah servis</span><strong><?= (int) $summary['total'] ?></strong></div></div>
    <div class="col"><div class="report-detail-kpi"><span>Total biaya</span><strong><?= e(format_rupiah($summary['total_cost'])) ?></strong></div></div>
    <div class="col"><div class="report-detail-kpi"><span>Kilometer saat ini</span><strong><?= e(format_km($vehicle['current_km'])) ?></strong></div></div>
    <div class="col"><div class="report-detail-kpi"><span>Servis terakhir di periode</span><strong><?= !empty($services) ? e(format_date($services[0]['service_date'])) : 'Belum ada' ?></strong></div></div>
  </div>
  <div class="table-responsive"><table class="table table-sm table-bordered mb-0">
  <thead><tr><th>Tanggal</th><th>Perawatan</th><th>Kilometer</th><th>Biaya</th><th>Bengkel / Catatan</th></tr></thead><tbody>
  <?php foreach ($services as $s): ?>
    <tr><td><?= e(format_date($s['service_date'])) ?></td><td><?= e($s['type_name']) ?></td>
    <td><?= e(format_km($s['odometer_km'])) ?></td><td><?= e(format_rupiah($s['cost'])) ?></td>
    <td class="small"><?= e(trim(($s['workshop'] ?? '') . ' ' . ($s['notes'] ?? ''))) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$services): ?>
    <tr><td colspan="5">
      <div class="report-empty-row">
        <span>Tidak ada servis pada periode ini.</span>
        <a class="btn btn-sm btn-outline-primary no-print" href="<?= e(url('vehicles/' . $vehicle['id'] . '/services/create')) ?>">Catat servis</a>
      </div>
    </td></tr>
  <?php endif; ?>
  </tbody></table></div>
</div></div>
