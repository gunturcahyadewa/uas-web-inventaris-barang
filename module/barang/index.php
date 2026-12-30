<div class="page-head">
  <h2>Data barang</h2>
  <?php if (isAdmin()): ?><a class="btn" href="<?= BASE_URL ?>/barang/tambah">Tambah barang</a><?php endif; ?>
</div>
<div class="card" id="barang" data-base="<?= BASE_URL ?>" data-csrf="<?= csrf_token() ?>" data-admin="<?= isAdmin() ? '1' : '' ?>">
  <div class="filters">
    <label>Cari barang<input type="search" id="keyword" placeholder="Ketik nama barang" autocomplete="off"></label>
    <label>Kategori<select id="kategori">
      <option value="">Semua kategori</option><option>Komputer</option><option>Elektronik</option><option>Hand Phone</option>
    </select></label>
  </div>
  <p id="status" aria-live="polite"></p>
  <table class="data">
    <thead><tr><th>Gambar</th><th>Nama barang</th><th>Kategori</th><th>Harga beli</th><th>Harga jual</th><th>Stok</th>
      <?php if (isAdmin()): ?><th>Aksi</th><?php endif; ?></tr></thead>
    <tbody id="barang-list"></tbody>
  </table>
  <nav id="pagination" aria-label="Navigasi halaman"></nav>
</div>
<script src="<?= BASE_URL ?>/assets/js/barang-list.js"></script>
