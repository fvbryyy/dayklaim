// JavaScript halaman publik Dayklaim.
document.addEventListener('DOMContentLoaded', function () {
  // FAQ Beranda: klik pertanyaan untuk membuka/menutup jawaban.
  document.querySelectorAll('.faqitem .q').forEach(function (q) {
    q.style.cursor = 'pointer';
    q.addEventListener('click', function () {
      var item = q.closest('.faqitem');
      var jawab = item.querySelector('.a');
      var tanda = q.querySelector('.pm');
      if (!jawab) return;
      var terbuka = !jawab.hidden;
      jawab.hidden = terbuka;
      if (tanda) tanda.textContent = terbuka ? '+' : '\u2212';
    });
  });

  // Konfirmasi sebelum mengirim form pemesanan.
  var form = document.querySelector('form[data-konfirmasi]');
  if (form) {
    form.addEventListener('submit', function (e) {
      if (!confirm('Kirim pesanan sekarang?')) e.preventDefault();
    });
  }
});
