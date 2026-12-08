<?php /** @var array $rows */ ?>
<div class="table-responsive">
<table class="table table-sm align-middle mb-0">
  <thead><tr><th>Perawatan</th><th>Terakhir</th><th>Berikutnya</th><th>Sisa</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['type_name']) ?></td>
      <?php if ($r['status'] === 'no_history'): ?>
        <td colspan="3" class="text-muted small">Belum ada riwayat</td>
      <?php else: ?>
        <td class="small"><?= e(format_date($r['last_date'])) ?><br><span class="text-muted"><?= e(format_km($r['last_km'])) ?></span></td>
        <td class="small">
          <?php if ($r['next_km'] !== null): ?><?= e(format_km($r['next_km'])) ?><br><?php endif; ?>
          <?php if ($r['next_date'] !== null): ?><span class="text-muted"><?= e(format_date($r['next_date'])) ?></span><?php endif; ?>
        </td>
        <td class="small">
          <?php if ($r['remaining_km'] !== null): ?>
            <?= $r['remaining_km'] < 0 ? 'Lewat ' . e(format_km(-$r['remaining_km'])) : e(format_km($r['remaining_km'])) ?>
            <?php if ($r['estimate_days'] !== null): ?><br><span class="text-muted">(estimasi &plusmn;<?= (int) $r['estimate_days'] ?> hari)</span><?php endif; ?>
          <?php endif; ?>
          <?php if ($r['remaining_days'] !== null): ?>
            <br><?= $r['remaining_days'] < 0 ? 'Lewat ' . (int) -$r['remaining_days'] . ' hari' : (int) $r['remaining_days'] . ' hari' ?>
          <?php endif; ?>
        </td>
      <?php endif; ?>
      <td><?= status_badge($r['status']) ?></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="text-muted">Belum ada interval aktif. Atur di halaman interval.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
