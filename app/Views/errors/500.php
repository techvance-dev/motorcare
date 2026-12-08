<div class="text-center py-5"><h1 class="display-6">Terjadi kesalahan</h1>
<p class="lead">Aplikasi mengalami masalah. Pastikan database sudah dipasang (database/schema.sql).</p>
<?php if (!empty($message)): ?><pre class="text-start bg-white border p-3 small"><?= e($message) ?></pre><?php endif; ?></div>
