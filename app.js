/* =====================================================
   app.js - JavaScript aplikasi (hanya satu tugas).
   Setiap link hapus (class "hapus") menampilkan dialog konfirmasi
   dulu. Kalau pengguna klik Batal, link tidak dijalankan.
   ===================================================== */
document.querySelectorAll('.hapus').forEach(function (link) {
  link.addEventListener('click', function (e) {
    if (!confirm('Yakin ingin menghapus data ini?')) {
      e.preventDefault();
    }
  });
});
