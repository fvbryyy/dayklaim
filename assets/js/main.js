// JavaScript halaman publik (tambahkan seperlunya).
// Contoh: konfirmasi sebelum mengirim form pemesanan.
document.addEventListener('DOMContentLoaded', function () {
  var form = document.querySelector('form[data-konfirmasi]');
  if (form) {
    form.addEventListener('submit', function (e) {
      if (!confirm('Kirim pesanan sekarang?')) e.preventDefault();
    });
  }
});
