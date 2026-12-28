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

// Ticker statistik Beranda: angka menghitung naik saat terlihat.
document.addEventListener('DOMContentLoaded', () => {
  const angka = document.querySelectorAll('.stat .num');
  if (!angka.length) return;
  const format = (n) => n.toLocaleString('id-ID');
  const jalankan = (el) => {
    const teks = el.textContent.trim();
    const awalan = teks.startsWith('±') ? '±' : '';
    const target = parseInt(teks.replace(/[^0-9]/g, ''), 10);
    if (!target) return;
    const mulai = performance.now();
    const durasi = 1400;
    const langkah = (sekarang) => {
      const p = Math.min((sekarang - mulai) / durasi, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = awalan + format(Math.round(target * eased));
      if (p < 1) requestAnimationFrame(langkah);
    };
    requestAnimationFrame(langkah);
  };
  const pengamat = new IntersectionObserver((entri) => {
    entri.forEach((e) => {
      if (e.isIntersecting && !e.target.dataset.tickerJalan) {
        e.target.dataset.tickerJalan = '1';
        jalankan(e.target);
        pengamat.unobserve(e.target);
      }
    });
  }, { threshold: 0.15 });
  angka.forEach((el) => pengamat.observe(el));
  setTimeout(() => {
    angka.forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.top < window.innerHeight && !el.dataset.tickerJalan) {
        el.dataset.tickerJalan = '1';
        jalankan(el);
      }
    });
  }, 600);
});
