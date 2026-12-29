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
    const pakaiPemisah = /\d\.\d/.test(teks);
    const target = parseInt(teks.replace(/[^0-9]/g, ''), 10);
    if (!target) return;
    const mulai = performance.now();
    const durasi = 1400;
    const langkah = (sekarang) => {
      const p = Math.min((sekarang - mulai) / durasi, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      const nilai = Math.round(target * eased);
      el.textContent = awalan + (pakaiPemisah ? format(nilai) : String(nilai));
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

// Baris varian form pesan: ukuran + lengan + jumlah, bisa ditambah.
document.addEventListener('DOMContentLoaded', () => {
  const daftar = document.getElementById('daftarVarian');
  if (!daftar) return;
  const totalEl = document.getElementById('totalPcs');
  const hintEl = document.getElementById('totalHint');
  const jumlahEl = document.getElementById('jumlahTotal');
  const pilihanUkuran = ['S', 'M', 'L', 'XL', 'XXL', 'Anak', 'Custom (cm)'];
  const pilihanLengan = ['Pendek', '3/4', '7/8', 'Panjang'];
  const opsi = (daftarOpsi, terpilih) => daftarOpsi.map((o) =>
    '<option value="' + o + '"' + (o === terpilih ? ' selected' : '') + '>' + o + '</option>').join('');
  const hitung = () => {
    let total = 0;
    daftar.querySelectorAll('.varian-jumlah').forEach((input) => {
      const nilai = Math.max(0, parseInt(input.value, 10) || 0);
      input.value = nilai;
      total += nilai;
    });
    totalEl.textContent = total + ' pcs';
    jumlahEl.value = total;
    hintEl.textContent = total >= 12 ? 'sudah memenuhi minimal order' : 'kurang ' + (12 - total) + ' pcs lagi';
  };
  const buatBaris = (ukuran, lengan, jumlah) => {
    const row = document.createElement('div');
    row.className = 'varian-row';
    row.innerHTML =
      '<select name="varian_ukuran[]" aria-label="Ukuran">' + opsi(pilihanUkuran, ukuran) + '</select>' +
      '<select name="varian_lengan[]" aria-label="Model lengan">' + opsi(pilihanLengan, lengan) + '</select>' +
      '<div class="stepper">' +
        '<button type="button" class="step-btn" data-aksi="kurang" aria-label="Kurangi">&minus;</button>' +
        '<input type="number" class="varian-jumlah" name="varian_jumlah[]" value="' + jumlah + '" min="0" inputmode="numeric" aria-label="Jumlah">' +
        '<button type="button" class="step-btn" data-aksi="tambah" aria-label="Tambah">+</button>' +
      '</div>' +
      '<button type="button" class="varian-hapus" aria-label="Hapus varian">&times;</button>';
    const input = row.querySelector('.varian-jumlah');
    row.querySelectorAll('.step-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const delta = btn.dataset.aksi === 'tambah' ? 1 : -1;
        input.value = Math.max(0, (parseInt(input.value, 10) || 0) + delta);
        hitung();
      });
    });
    input.addEventListener('input', hitung);
    row.querySelector('.varian-hapus').addEventListener('click', () => {
      if (daftar.children.length > 1) row.remove();
      hitung();
    });
    daftar.appendChild(row);
    hitung();
  };
  buatBaris('M', 'Pendek', 0);
  buatBaris('L', 'Pendek', 0);
  document.getElementById('tambahVarian').addEventListener('click', () => buatBaris('L', 'Pendek', 0));
});

// Animasi muncul halus saat section/kartu masuk layar.
document.addEventListener('DOMContentLoaded', () => {
  const target = document.querySelectorAll(
    '.prod2, .stats, .why2, .gal2, .prodsec, .faq2, .cara2, .ptile, .whycard, .step2, .pcard, .gph'
  );
  if (!target.length || !('IntersectionObserver' in window)) return;
  target.forEach((el) => el.classList.add('reveal'));
  const pengamat = new IntersectionObserver((entri) => {
    entri.forEach((e) => {
      if (e.isIntersecting) {
        e.target.classList.add('tampil');
        pengamat.unobserve(e.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  target.forEach((el) => pengamat.observe(el));
});

// Navbar: transparan di atas, hitam pekat setelah scroll.
document.addEventListener('DOMContentLoaded', () => {
  const navbar = document.querySelector('.navbar');
  if (!navbar) return;
  const cek = () => navbar.classList.toggle('scrolled', window.scrollY > 40);
  window.addEventListener('scroll', cek, { passive: true });
  cek();
});

// Menu mobile: tombol hamburger membuka/menutup menu.
document.addEventListener('DOMContentLoaded', () => {
  const tombol = document.querySelector('.btn-menu-mobile');
  const menu = document.querySelector('.nav-menu');
  if (!tombol || !menu) return;
  tombol.addEventListener('click', () => menu.classList.toggle('buka'));
});

// Area upload: tampilkan nama file setelah dipilih
document.querySelectorAll('.drop input[type="file"]').forEach(function (input) {
  input.addEventListener('change', function () {
    var label = input.closest('.drop');
    var judul = label.querySelector('b');
    if (input.files.length && judul) {
      judul.textContent = input.files[0].name;
    }
  });
});

// Cegah klik dobel pada tombol kirim form
document.querySelectorAll('form').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (event.defaultPrevented) return;
    var tombol = form.querySelector('button[type="submit"]');
    if (tombol) {
      tombol.disabled = true;
      tombol.textContent = 'Memproses...';
    }
  });
});

// Menu mobile panel admin: hamburger membuka/menutup sidebar.
document.addEventListener('DOMContentLoaded', () => {
  const tombol = document.querySelector('.btn-menu-admin');
  const menu = document.querySelector('.smenu');
  if (!tombol || !menu) return;
  tombol.addEventListener('click', () => {
    const buka = menu.classList.toggle('buka');
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
    tombol.innerHTML = buka ? '&times;' : '&#9776;';
  });
});

// Area upload foto (.drop): tampilkan pratinjau + nama file setelah dipilih,
// supaya admin tahu foto sudah terpilih sebelum form dikirim.
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.drop input[type="file"]').forEach((input) => {
    input.addEventListener('change', () => {
      const kotak = input.closest('.drop');
      const berkas = input.files && input.files[0];
      if (!kotak || !berkas) return;
      let img = kotak.querySelector('.pratinjau-foto');
      if (!img) {
        img = document.createElement('img');
        img.className = 'pratinjau-foto';
        img.alt = 'Pratinjau foto terpilih';
        kotak.insertBefore(img, kotak.querySelector('b'));
      }
      img.src = URL.createObjectURL(berkas);
      const judul = kotak.querySelector('b');
      if (judul) judul.textContent = berkas.name;
      const fmt = kotak.querySelector('.fmt');
      if (fmt) fmt.textContent = 'Klik untuk mengganti foto';
      kotak.classList.add('ada-foto');
    });
  });
});
