// Konfirmasi aksi (form dengan data-confirm) dan tombol cetak
document.addEventListener('submit', function (e) {
  var msg = e.target.getAttribute && e.target.getAttribute('data-confirm');
  if (msg && !window.confirm(msg)) { e.preventDefault(); }
});
document.addEventListener('click', function (e) {
  if (e.target.closest && e.target.closest('[data-print]')) { window.print(); }
});

// Masuk otomatis menggunakan akun demo
document.addEventListener('click', function (e) {
  var b = e.target.closest && e.target.closest('[data-fill-login]');
  if (!b) { return; }
  var f = document.querySelector('form[action$="/login"]');
  if (!f) { return; }
  f.querySelector('[name=email]').value = b.getAttribute('data-email');
  f.querySelector('[name=password]').value = b.getAttribute('data-password');
  f.requestSubmit();
});
