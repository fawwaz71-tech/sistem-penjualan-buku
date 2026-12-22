<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>Detail Buku</h1>
<table>
    <tr><th>Kode Buku</th><td><?= esc($book['kode_buku']) ?></td></tr>
    <tr><th>ISBN</th><td><?= esc($book['isbn'] ?? '-') ?></td></tr>
    <tr><th>Judul</th><td><?= esc($book['judul']) ?></td></tr>
    <tr><th>Kategori</th><td><?= esc($book['nama_kategori']) ?></td></tr>
    <tr><th>Penulis</th><td><?= esc($book['nama_penulis']) ?></td></tr>
    <tr><th>Penerbit</th><td><?= esc($book['nama_penerbit']) ?></td></tr>
    <tr><th>Tahun Terbit</th><td><?= esc($book['tahun_terbit'] ?? '-') ?></td></tr>
    <tr><th>Harga</th><td>Rp <?= number_format((float) $book['harga'], 0, ',', '.') ?></td></tr>
    <tr><th>Stok</th><td><?= esc($book['stok']) ?></td></tr>
    <tr><th>Deskripsi</th><td><?= esc($book['deskripsi'] ?? '-') ?></td></tr>
</table>
<p><a href="<?= site_url('buku') ?>">Kembali ke daftar buku</a></p>
<?= $this->endSection() ?>
