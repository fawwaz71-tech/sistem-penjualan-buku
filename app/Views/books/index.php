<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>Data Buku</h1>
<p><a class="button" href="<?= site_url('buku/create') ?>">Tambah Buku</a></p>
<?php if (empty($books)): ?><p>Belum ada data buku.</p><?php else: ?>
<table>
    <thead><tr><th>ID</th><th>Kode</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Penerbit</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody><?php foreach ($books as $book): ?>
        <tr>
            <td><?= esc($book['id']) ?></td><td><?= esc($book['kode_buku']) ?></td><td><?= esc($book['judul']) ?></td>
            <td><?= esc($book['nama_kategori']) ?></td><td><?= esc($book['nama_penulis']) ?></td><td><?= esc($book['nama_penerbit']) ?></td>
            <td>Rp <?= number_format((float) $book['harga'], 0, ',', '.') ?></td><td><?= esc($book['stok']) ?></td>
            <td><div class="actions">
                <a href="<?= site_url('buku/' . $book['id']) ?>">Detail</a>
                <a href="<?= site_url('buku/' . $book['id'] . '/edit') ?>">Ubah</a>
                <form method="post" action="<?= site_url('buku/' . $book['id'] . '/delete') ?>" onsubmit="return confirm('Hapus buku ini?')"><?= csrf_field() ?><button type="submit">Hapus</button></form>
            </div></td>
        </tr>
    <?php endforeach ?></tbody>
</table>
<?php endif ?>
<?= $this->endSection() ?>
