// JavaScript halaman publik Dayklaim.
document.addEventListener('DOMContentLoaded', () => {
  // FAQ Beranda: klik pertanyaan untuk membuka/menutup jawaban.
  // (Kursor pointer diatur di CSS: .faqitem .q)
  document.querySelectorAll('.faqitem .q').forEach((q) => {
    q.addEventListener('click', () => {
      const item = q.closest('.faqitem');
      const jawab = item?.querySelector('.a');
      if (!item || !jawab) return;
      const tanda = q.querySelector('.pm');
      const terbuka = !jawab.hidden;
      jawab.hidden = terbuka;
      if (tanda) tanda.textContent = terbuka ? '+' : '\u2212';
    });
  });

  // Konfirmasi sebelum mengirim form pemesanan.
  const form = document.querySelector('form[data-konfirmasi]');
  if (form) {
    form.addEventListener('submit', (event) => {
      if (!confirm('Kirim pesanan sekarang?')) event.preventDefault();
    });
  }
});
