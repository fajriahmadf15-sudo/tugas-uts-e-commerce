document.querySelectorAll('form.konfirmasi').forEach(function (f) {
  f.addEventListener('submit', function (ev) {
    if (!confirm('Hapus data ini?')) ev.preventDefault();
  });
});
