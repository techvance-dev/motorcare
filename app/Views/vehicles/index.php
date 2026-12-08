<?php $activeCount = count($vehicles); $archivedCount = count($archived); ?>
<div class="d-flex justify-content-between align-items-center mb-3 vehicle-index-heading">
  <div>
    <h1 class="h3 mb-1">Kendaraan</h1>
    <p class="page-subtitle mb-0">Kelola kendaraan dan pantau kilometer terakhirnya.</p>
  </div>
  <div class="vehicle-index-actions">
    <div class="report-overview-stats">
      <span><strong><?= $activeCount ?></strong> aktif</span>
      <span><strong><?= $archivedCount ?></strong> diarsipkan</span>
    </div>
    <a href="<?= e(url('vehicles/create')) ?>" class="btn btn-primary">+ Tambah kendaraan</a>
  </div>
</div>

<?php if ($vehicles): ?>
<div class="row g-2 vehicle-index-grid">
  <?php foreach ($vehicles as $v): ?>
    <div class="<?= count($vehicles) === 1 ? 'col-lg-7' : 'col-xl-6' ?>">
      <article class="card h-100 vehicle-list-card">
        <div class="card-body">
          <div class="vehicle-list-heading">
            <div>
              <span class="vehicle-overline">Kendaraan aktif</span>
              <h2><a href="<?= e(url('vehicles/' . $v['id'])) ?>"><?= e($v['name']) ?></a></h2>
              <p><?= e($v['brand'] . ' ' . $v['model']) ?></p>
            </div>
            <div class="vehicle-odometer">
              <span>Kilometer saat ini</span>
              <strong><?= e(format_km($v['current_km'])) ?></strong>
            </div>
          </div>
          <div class="vehicle-list-meta">
            <div><span>Tahun</span><strong><?= e($v['year']) ?></strong></div>
            <div><span>Plat nomor</span><strong><?= e($v['plate_number'] ?: 'Belum diisi') ?></strong></div>
          </div>
          <div class="vehicle-list-actions">
            <a class="btn btn-outline-primary btn-sm" href="<?= e(url('vehicles/' . $v['id'])) ?>">Detail kendaraan</a>
            <a class="btn btn-outline-secondary btn-sm" href="<?= e(url('vehicles/' . $v['id'] . '/odometer')) ?>">Update km</a>
          </div>
        </div>
      </article>
    </div>
  <?php endforeach; ?>

  <?php if (count($vehicles) === 1): $v = $vehicles[0]; ?>
    <div class="col-lg-5">
      <section class="card h-100 vehicle-quick-card">
        <div class="card-body">
          <span class="vehicle-overline">Akses cepat</span>
          <h2>Rawat <?= e($v['name']) ?></h2>
          <p>Pilih tindakan untuk melanjutkan pengelolaan kendaraan.</p>
          <a href="<?= e(url('vehicles/' . $v['id'] . '/services/create')) ?>">
            <span><strong>Catat servis</strong><small>Simpan pekerjaan dan biaya perawatan.</small></span>
            <span aria-hidden="true">&rarr;</span>
          </a>
          <a href="<?= e(url('vehicles/' . $v['id'] . '/settings')) ?>">
            <span><strong>Atur interval</strong><small>Sesuaikan jadwal dari buku manual.</small></span>
            <span aria-hidden="true">&rarr;</span>
          </a>
        </div>
      </section>
    </div>
  <?php endif; ?>
</div>
<?php else: ?>
  <div class="empty-state vehicle-empty-state">
    <h2>Belum ada kendaraan aktif</h2>
    <p>Tambahkan kendaraan untuk mulai mencatat servis dan memantau kilometer.</p>
    <a href="<?= e(url('vehicles/create')) ?>" class="btn btn-primary">Tambah kendaraan</a>
  </div>
<?php endif; ?>

<?php if ($archived): ?>
<section class="archived-vehicles">
  <div class="archived-vehicles-heading">
    <div>
      <h2>Diarsipkan</h2>
      <p>Kendaraan yang diarsipkan tetap tersimpan dan bisa diaktifkan kembali.</p>
    </div>
    <span><?= $archivedCount ?> kendaraan</span>
  </div>
  <div class="archived-vehicle-list">
    <?php foreach ($archived as $v): ?>
      <div class="archived-vehicle">
        <span><strong><?= e($v['name']) ?></strong><small><?= e($v['brand'] . ' ' . $v['model']) ?></small></span>
        <form method="post" action="<?= e(url('vehicles/' . $v['id'] . '/archive')) ?>" class="m-0"><?= csrf_field() ?>
          <button class="btn btn-sm btn-outline-primary">Aktifkan kembali</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
