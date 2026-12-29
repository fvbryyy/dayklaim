<?php // Kaki panel admin: menutup .content, .main, .admin, dan .page. ?>
    </div>
  </div>
</div>
</div>
<div class="modal-keluar" id="modalKeluar" hidden>
  <div class="modal-keluar-box" role="dialog" aria-modal="true" aria-labelledby="modalKeluarTeks">
    <p id="modalKeluarTeks">Anda yakin ingin keluar?</p>
    <div class="modal-keluar-aksi">
      <button type="button" class="mk-batal" id="mkBatal">Batal</button>
      <a class="mk-keluar" id="mkKeluar" href="<?= BASE_URL ?>/admin/logout.php">Keluar</a>
    </div>
  </div>
</div>
<script>
(function () {
  var pemicu = document.querySelector('.js-keluar');
  var modal = document.getElementById('modalKeluar');
  var batal = document.getElementById('mkBatal');
  var keluar = document.getElementById('mkKeluar');
  if (!pemicu || !modal) return;
  var tutup = function () {
    modal.hidden = true;
    document.body.style.overflow = '';
  };
  pemicu.addEventListener('click', function (e) {
    e.preventDefault();
    document.body.style.overflow = 'hidden';
    modal.hidden = false;
    if (batal) batal.focus();
  });
  if (batal) batal.addEventListener('click', tutup);
  if (keluar) keluar.addEventListener('click', function () { document.body.style.overflow = ''; });
  modal.addEventListener('click', function (e) { if (e.target === modal) tutup(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) tutup(); });
})();
</script>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
