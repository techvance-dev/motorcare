<?php
  $defaultCount = 0;
  $customCount = 0;
  $activeCount = 0;
  foreach ($types as $type) {
      if ($type['user_id'] === null) {
          $defaultCount++;
      } else {
          $customCount++;
      }
      if ($type['is_active']) {
          $activeCount++;
      }
  }
?>
<div class="d-flex justify-content-between align-items-center mb-3 type-index-heading">
  <div>
    <h1 class="h3 mb-1">Jenis perawatan</h1>
    <p class="page-subtitle mb-0">Kelola pekerjaan servis dan interval acuannya.</p>
  </div>
  <div class="type-index-actions">
    <div class="report-overview-stats">
      <span><strong><?= count($types) ?></strong> jenis</span>
      <span><strong><?= $defaultCount ?></strong> bawaan</span>
      <span><strong><?= $customCount ?></strong> buatan Anda</span>
    </div>
    <a class="btn btn-primary" href="<?= e(url('maintenance-types/create')) ?>">+ Jenis baru</a>
  </div>
</div>
<div class="type-interval-note">
  <strong><?= $activeCount ?> jenis aktif</strong>
  <span>Interval acuan menjadi nilai awal. Sesuaikan interval sebenarnya dari pengaturan masing-masing kendaraan.</span>
</div>

<?php if ($types): ?>
<div class="type-grid">
  <?php foreach ($types as $t): ?>
    <?php
      $isDefault = $t['user_id'] === null;
      $intervals = [];
      if ($t['default_interval_km']) {
          $intervals[] = format_km($t['default_interval_km']);
      }
      if ($t['default_interval_months']) {
          $intervals[] = (int) $t['default_interval_months'] . ' bulan';
      }
    ?>
    <article class="type-card">
      <div class="type-card-heading">
        <div class="type-card-identity">
          <span class="type-card-mark" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($t['name'], 0, 1))) ?></span>
          <div>
            <h2><?= e($t['name']) ?></h2>
            <p><?= e($t['description'] ?: 'Tidak ada deskripsi tambahan.') ?></p>
          </div>
        </div>
        <span class="type-status <?= $t['is_active'] ? 'is-active' : 'is-inactive' ?>"><?= $t['is_active'] ? 'Aktif' : 'Nonaktif' ?></span>
      </div>
      <div class="type-card-interval">
        <span>Interval acuan</span>
        <strong><?= e($intervals ? implode(' · ', $intervals) : 'Belum diatur') ?></strong>
      </div>
      <div class="type-card-footer">
        <span class="type-source <?= $isDefault ? 'is-default' : 'is-custom' ?>"><?= $isDefault ? 'Bawaan sistem' : 'Buatan Anda' ?></span>
        <?php if (!$isDefault): ?>
          <div class="type-card-actions">
            <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('maintenance-types/' . $t['id'] . '/edit')) ?>">Ubah</a>
            <form method="post" action="<?= e(url('maintenance-types/' . $t['id'] . '/toggle')) ?>" class="m-0"><?= csrf_field() ?>
              <button class="btn btn-sm btn-outline-secondary"><?= $t['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
            </form>
          </div>
        <?php else: ?>
          <span class="type-card-note">Interval dapat disesuaikan per kendaraan</span>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php else: ?>
  <div class="empty-state type-empty-state">
    <h2>Belum ada jenis perawatan</h2>
    <p>Buat jenis perawatan agar pencatatan servis lebih teratur.</p>
    <a class="btn btn-primary" href="<?= e(url('maintenance-types/create')) ?>">Tambah jenis perawatan</a>
  </div>
<?php endif; ?>
