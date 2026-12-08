<div class="d-flex justify-content-between align-items-end mb-3 report-index-heading">
  <div>
    <h1 class="h3 mb-1">Laporan</h1>
    <p class="page-subtitle mb-0">Ringkasan servis dan biaya per kendaraan.</p>
  </div>
  <?php
    $totalServices = 0;
    $totalCost = 0;
    $vehiclesWithServices = 0;
    $monthlyServices = 0;
    $maxMonthlyCost = 0;
    foreach ($summaries as $item) {
        $totalServices += (int) $item['total'];
        $totalCost += (float) $item['total_cost'];
        if ((int) $item['total'] > 0) {
            $vehiclesWithServices++;
        }
    }
    foreach ($monthlySummary as $month) {
        $monthlyServices += (int) $month['total'];
        $maxMonthlyCost = max($maxMonthlyCost, (float) $month['total_cost']);
    }
  ?>
  <div class="report-overview-stats">
    <span><strong><?= count($vehicles) ?></strong> kendaraan</span>
    <span><strong><?= $totalServices ?></strong> servis tercatat</span>
    <span><strong><?= e(format_rupiah($totalCost)) ?></strong> total biaya</span>
  </div>
</div>
<div class="row g-2 report-grid">
<?php foreach ($vehicles as $v): ?>
  <?php $summary = $summaries[(int) $v['id']] ?? ['total' => 0, 'total_cost' => 0, 'latest_date' => null]; ?>
  <div class="<?= count($vehicles) === 1 ? 'col-lg-7' : 'col-xl-6' ?>">
    <a class="card report-card h-100 text-decoration-none" href="<?= e(url('reports/vehicles/' . $v['id'])) ?>">
      <div class="card-body">
        <div class="report-card-heading">
          <div>
            <div class="report-card-title"><?= e($v['name']) ?></div>
            <div class="report-card-meta"><?= e($v['brand'] . ' ' . $v['model'] . ' (' . $v['year'] . ')') ?></div>
          </div>
          <span class="report-card-action">Buka laporan <span aria-hidden="true">&rarr;</span></span>
        </div>
        <div class="report-card-kpis">
          <div><span>Kilometer saat ini</span><strong><?= e(format_km($v['current_km'])) ?></strong></div>
          <div><span>Total servis</span><strong><?= (int) $summary['total'] ?></strong></div>
          <div><span>Total biaya</span><strong><?= e(format_rupiah($summary['total_cost'])) ?></strong></div>
          <div><span>Servis terakhir</span><strong><?= $summary['latest_date'] ? e(format_date($summary['latest_date'])) : 'Belum ada' ?></strong></div>
        </div>
      </div>
    </a>
  </div>
<?php endforeach; ?>
<?php if (count($vehicles) === 1): $v = $vehicles[0]; ?>
  <div class="col-lg-5">
    <section class="card h-100 report-insight-card">
      <div class="card-body">
        <span class="report-insight-label">Ringkasan data</span>
        <?php if ($totalServices > 0): ?>
          <h2><?= $vehiclesWithServices ?> dari <?= count($vehicles) ?> kendaraan memiliki catatan servis</h2>
          <p><?= $totalServices ?> servis tercatat dengan total biaya <?= e(format_rupiah($totalCost)) ?>.</p>
          <a class="btn btn-primary btn-sm" href="<?= e(url('reports/vehicles/' . $v['id'])) ?>">Lihat laporan lengkap</a>
        <?php else: ?>
          <h2>Riwayat servis belum tersedia</h2>
          <p>Catat servis pertama agar laporan biaya, kilometer, dan tanggal perawatan mulai terisi.</p>
          <a class="btn btn-primary btn-sm" href="<?= e(url('vehicles/' . $v['id'] . '/services/create')) ?>">Catat servis pertama</a>
        <?php endif; ?>
      </div>
    </section>
  </div>
<?php endif; ?>
<?php if (!$vehicles): ?>
  <div class="col-12">
    <div class="empty-state">
      <h2>Belum ada kendaraan untuk dilaporkan</h2>
      <p>Tambahkan kendaraan terlebih dahulu untuk melihat ringkasan servisnya.</p>
      <a class="btn btn-primary" href="<?= e(url('vehicles/create')) ?>">Tambah kendaraan</a>
    </div>
  </div>
<?php endif; ?>
</div>
<?php if ($vehicles): ?>
<section class="report-trend">
  <div class="report-trend-heading">
    <div>
      <h2>Pengeluaran servis</h2>
      <p>Ringkasan biaya dalam enam bulan terakhir.</p>
    </div>
    <span><?= e(format_rupiah($totalCost)) ?> <small>total keseluruhan</small></span>
  </div>
  <?php if ($monthlyServices > 0): ?>
    <div class="monthly-chart" role="img" aria-label="Grafik pengeluaran servis selama enam bulan terakhir">
      <?php foreach ($monthlySummary as $month): ?>
        <?php $barHeight = $maxMonthlyCost > 0 ? (int) max(4, round(((float) $month['total_cost'] / $maxMonthlyCost) * 100)) : 4; ?>
        <div class="monthly-chart-column" title="<?= e($month['label'] . ': ' . format_rupiah($month['total_cost'])) ?>">
          <strong><?= e(format_rupiah($month['total_cost'])) ?></strong>
          <div class="monthly-chart-track"><span style="height: <?= $barHeight ?>%"></span></div>
          <small><?= e($month['label']) ?></small>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="report-trend-empty">
      <div>
        <strong>Belum ada biaya servis dalam enam bulan terakhir</strong>
        <p>Grafik akan terisi otomatis saat catatan servis ditambahkan.</p>
      </div>
      <?php if (count($vehicles) === 1): ?>
        <a class="btn btn-primary btn-sm" href="<?= e(url('vehicles/' . $vehicles[0]['id'] . '/services/create')) ?>">Catat servis</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>
<?php endif; ?>
<section class="report-guide">
  <div class="report-guide-heading">
    <div>
      <h2>Yang ada di laporan</h2>
      <p>Data akan bertambah otomatis setiap kali Anda mencatat servis.</p>
    </div>
  </div>
  <div class="report-guide-grid">
    <article class="report-guide-item">
      <span class="report-guide-number">01</span>
      <div><h3>Riwayat perawatan</h3><p>Tanggal servis, jenis pekerjaan, dan kilometer kendaraan.</p></div>
    </article>
    <article class="report-guide-item">
      <span class="report-guide-number">02</span>
      <div><h3>Ringkasan biaya</h3><p>Total pengeluaran dari catatan servis yang tersimpan.</p></div>
    </article>
    <article class="report-guide-item">
      <span class="report-guide-number">03</span>
      <div><h3>Filter dan cetak</h3><p>Pilih periode laporan lalu cetak sesuai kebutuhan.</p></div>
    </article>
  </div>
</section>
