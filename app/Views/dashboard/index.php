<div class="d-flex justify-content-between align-items-center mb-3">
  <div class="page-heading-copy">
    <h1 class="h3 mb-0">Dashboard</h1>
    <p class="page-subtitle">Ringkasan kondisi kendaraan dan jadwal perawatan Anda.</p>
  </div>
  <a href="<?= e(url('vehicles/create')) ?>" class="btn btn-primary">+ Tambah kendaraan</a>
</div>

<div class="dashboard-kpis" aria-label="Ringkasan perawatan">
  <article class="dashboard-kpi kpi-vehicles">
    <span class="kpi-label">Kendaraan aktif</span>
    <strong class="kpi-value"><?= (int) $summary['vehicles'] ?></strong>
    <span class="kpi-note">terpantau di akun Anda</span>
  </article>
  <article class="dashboard-kpi kpi-overdue">
    <span class="kpi-label">Terlambat</span>
    <strong class="kpi-value"><?= (int) $summary['overdue'] ?></strong>
    <span class="kpi-note">jadwal perlu ditangani</span>
  </article>
  <article class="dashboard-kpi kpi-warning">
    <span class="kpi-label">Mendekati jadwal</span>
    <strong class="kpi-value"><?= (int) $summary['warning'] ?></strong>
    <span class="kpi-note">segera jadwalkan servis</span>
  </article>
  <article class="dashboard-kpi kpi-no-history">
    <span class="kpi-label">Belum ada riwayat</span>
    <strong class="kpi-value"><?= (int) $summary['no_history'] ?></strong>
    <span class="kpi-note">jenis perawatan aktif</span>
  </article>
</div>

<?php if (!$cards): ?>
  <div class="empty-state dashboard-empty">
    <h2>Mulai dengan kendaraan pertama</h2>
    <p>Tambahkan kendaraan untuk mulai memantau kilometer dan jadwal perawatannya.</p>
    <a href="<?= e(url('vehicles/create')) ?>" class="btn btn-primary">Tambah kendaraan</a>
  </div>
<?php else: ?>

<?php if ($alerts): ?>
  <div class="card border-danger mb-4"><div class="card-header bg-danger text-white">Pengingat perawatan</div>
  <ul class="list-group list-group-flush">
    <?php foreach ($alerts as $a): $r = $a['row']; ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span><strong><?= e($a['vehicle']['name']) ?></strong> &mdash; <?= e($r['type_name']) ?>
          <small class="text-muted">
            <?php if ($r['trigger'] === 'km' && $r['remaining_km'] !== null): ?>
              (<?= $r['remaining_km'] < 0 ? 'lewat ' . e(format_km(-$r['remaining_km'])) : 'sisa ' . e(format_km($r['remaining_km'])) ?>)
            <?php elseif ($r['remaining_days'] !== null): ?>
              (<?= $r['remaining_days'] < 0 ? 'lewat ' . (int) -$r['remaining_days'] . ' hari' : 'sisa ' . (int) $r['remaining_days'] . ' hari' ?>)
            <?php endif; ?>
          </small></span>
        <?= status_badge($r['status']) ?>
      </li>
    <?php endforeach; ?>
  </ul></div>
<?php else: ?>
  <?php if ($summary['no_history'] > 0): ?>
    <div class="alert alert-info dashboard-notice">
      Belum ada riwayat untuk <?= (int) $summary['no_history'] ?> jenis perawatan. Catat servis pertama agar jadwalnya bisa dipantau.
    </div>
  <?php else: ?>
    <div class="alert alert-success dashboard-notice">Semua perawatan yang memiliki riwayat masih aman.</div>
  <?php endif; ?>
<?php endif; ?>

<div class="row g-3">
<?php foreach ($cards as $c): $v = $c['vehicle']; ?>
  <div class="<?= count($cards) === 1 ? 'col-lg-8' : 'col-lg-6' ?>"><div class="card h-100 shadow-sm dashboard-vehicle-card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <a class="fw-semibold text-decoration-none" href="<?= e(url('vehicles/' . $v['id'])) ?>"><?= e($v['name']) ?></a>
      <?= status_badge($c['worst']) ?>
    </div>
    <div class="card-body">
      <p class="small text-muted mb-2"><?= e($v['brand'] . ' ' . $v['model'] . ' (' . $v['year'] . ')') ?> &middot; <strong><?= e(format_km($v['current_km'])) ?></strong></p>
      <?php $rows = $c['rows']; require __DIR__ . '/_status_table.php'; ?>
    </div>
    <div class="card-footer d-flex gap-2 no-print">
      <a class="btn btn-sm btn-outline-primary" href="<?= e(url('vehicles/' . $v['id'] . '/odometer')) ?>">Update km</a>
      <a class="btn btn-sm btn-outline-success" href="<?= e(url('vehicles/' . $v['id'] . '/services/create')) ?>">Catat servis</a>
    </div>
  </div></div>
<?php endforeach; ?>
<?php if (count($cards) === 1): $v = $cards[0]['vehicle']; ?>
  <div class="col-lg-4">
    <section class="card h-100 dashboard-next-card">
      <div class="card-header">Langkah berikutnya</div>
      <div class="card-body">
        <?php if ($summary['no_history'] > 0): ?>
          <p class="dashboard-next-intro">Catatan awal membantu MotorCare menghitung jadwal perawatan dengan tepat.</p>
          <a class="dashboard-next-step" href="<?= e(url('vehicles/' . $v['id'] . '/services/create')) ?>">
            <span class="next-step-number">1</span>
            <span><strong>Catat riwayat servis</strong><small>Mulai riwayat perawatan kendaraan.</small></span>
            <span class="next-step-arrow" aria-hidden="true">&rarr;</span>
          </a>
          <a class="dashboard-next-step" href="<?= e(url('vehicles/' . $v['id'] . '/settings')) ?>">
            <span class="next-step-number">2</span>
            <span><strong>Periksa interval servis</strong><small>Sesuaikan dengan buku manual.</small></span>
            <span class="next-step-arrow" aria-hidden="true">&rarr;</span>
          </a>
        <?php else: ?>
          <p class="dashboard-next-intro">Jadwal perawatan dihitung dari kilometer dan riwayat servis kendaraan.</p>
          <a class="dashboard-next-step" href="<?= e(url('vehicles/' . $v['id'] . '/services')) ?>">
            <span class="next-step-number">&#10003;</span>
            <span><strong>Lihat riwayat servis</strong><small>Periksa catatan perawatan sebelumnya.</small></span>
            <span class="next-step-arrow" aria-hidden="true">&rarr;</span>
          </a>
          <a class="dashboard-next-step" href="<?= e(url('vehicles/' . $v['id'] . '/settings')) ?>">
            <span class="next-step-number">+</span>
            <span><strong>Atur interval</strong><small>Kelola jadwal khusus kendaraan.</small></span>
            <span class="next-step-arrow" aria-hidden="true">&rarr;</span>
          </a>
        <?php endif; ?>
        <div class="dashboard-tip">
          <strong><?= $summary['no_history'] > 0 ? 'Mengapa jadwal belum muncul?' : 'Tentang status perawatan' ?></strong>
          <span><?= $summary['no_history'] > 0
              ? 'MotorCare perlu catatan servis dan interval kendaraan untuk menghitung jatuh tempo.'
              : 'Status dihitung dari catatan servis, interval, dan kilometer aktual kendaraan.' ?></span>
        </div>
      </div>
    </section>
  </div>
<?php endif; ?>
</div>
<?php endif; ?>
