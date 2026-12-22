<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>
<form method="post" action="<?= site_url($isEdit ? 'buku/' . $book['id'] . '/update' : 'buku/store') ?>">
    <?= csrf_field() ?>
    <label for="kode_buku">Kode Buku</label><input id="kode_buku" name="kode_buku" value="<?= esc(old('kode_buku', $book['kode_buku'] ?? '')) ?>" required>
    <label for="isbn">ISBN</label><input id="isbn" name="isbn" value="<?= esc(old('isbn', $book['isbn'] ?? '')) ?>">
    <label for="judul">Judul Buku</label><input id="judul" name="judul" value="<?= esc(old('judul', $book['judul'] ?? '')) ?>" required>
    <label for="kategori_id">Kategori</label><select id="kategori_id" name="kategori_id" required><option value="">-- Pilih Kategori --</option><?php foreach ($categories as $row): ?><option value="<?= esc($row['id']) ?>" <?= (string) old('kategori_id', $book['kategori_id'] ?? '') === (string) $row['id'] ? 'selected' : '' ?>><?= esc($row['nama_kategori']) ?></option><?php endforeach ?></select>
    <label for="penulis_id">Penulis</label><select id="penulis_id" name="penulis_id" required><option value="">-- Pilih Penulis --</option><?php foreach ($authors as $row): ?><option value="<?= esc($row['id']) ?>" <?= (string) old('penulis_id', $book['penulis_id'] ?? '') === (string) $row['id'] ? 'selected' : '' ?>><?= esc($row['nama_penulis']) ?></option><?php endforeach ?></select>
    <label for="penerbit_id">Penerbit</label><select id="penerbit_id" name="penerbit_id" required><option value="">-- Pilih Penerbit --</option><?php foreach ($publishers as $row): ?><option value="<?= esc($row['id']) ?>" <?= (string) old('penerbit_id', $book['penerbit_id'] ?? '') === (string) $row['id'] ? 'selected' : '' ?>><?= esc($row['nama_penerbit']) ?></option><?php endforeach ?></select>
    <label for="tahun_terbit">Tahun Terbit</label><input id="tahun_terbit" type="number" name="tahun_terbit" min="0" max="32767" value="<?= esc(old('tahun_terbit', $book['tahun_terbit'] ?? '')) ?>">
    <label for="harga">Harga (Rp)</label><input id="harga" type="number" name="harga" min="0" step="0.01" value="<?= esc(old('harga', $book['harga'] ?? '')) ?>" required>
    <label for="stok">Stok</label><input id="stok" type="number" name="stok" min="0" step="1" value="<?= esc(old('stok', $book['stok'] ?? '0')) ?>" required>
    <label for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi"><?= esc(old('deskripsi', $book['deskripsi'] ?? '')) ?></textarea>
    <p class="actions"><button type="submit">Simpan</button><a href="<?= site_url('buku') ?>">Kembali</a></p>
</form>
<?= $this->endSection() ?>
