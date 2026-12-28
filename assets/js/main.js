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

// Pemilih ukuran form pesan: tombol +/- dan total pcs otomatis.
document.addEventListener('DOMContentLoaded', () => {
  const item = document.querySelectorAll('.ukuran-item');
  if (!item.length) return;
  const totalEl = document.getElementById('totalPcs');
  const hintEl = document.getElementById('totalHint');
  const jumlahEl = document.getElementById('jumlahTotal');
  const hitung = () => {
    let total = 0;
    item.forEach((it) => {
      const input = it.querySelector('input');
      const nilai = Math.max(0, parseInt(input.value, 10) || 0);
      input.value = nilai;
      total += nilai;
      it.classList.toggle('ada', nilai > 0);
    });
    totalEl.textContent = total + ' pcs';
    jumlahEl.value = total;
    hintEl.textContent = total >= 12 ? 'sudah memenuhi minimal order' : 'kurang ' + (12 - total) + ' pcs lagi';
  };
  item.forEach((it) => {
    const input = it.querySelector('input');
    it.querySelectorAll('.step-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const delta = btn.dataset.aksi === 'tambah' ? 1 : -1;
        input.value = Math.max(0, (parseInt(input.value, 10) || 0) + delta);
        hitung();
      });
    });
    input.addEventListener('input', hitung);
  });
  hitung();
});
