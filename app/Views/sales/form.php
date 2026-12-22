<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>Tambah Transaksi Penjualan</h1>
<?php if (empty($customers) || empty($users) || empty($books)): ?>
    <p class="error">Pastikan data pelanggan, pengguna, dan buku dengan stok tersedia sudah dimasukkan sebelum membuat transaksi.</p>
<?php else: ?>
<form method="post" action="<?= site_url('penjualan/store') ?>">
    <?= csrf_field() ?>
    <label for="pelanggan_id">Pelanggan</label>
    <select id="pelanggan_id" name="pelanggan_id" required><option value="">-- Pilih Pelanggan --</option><?php foreach ($customers as $customer): ?><option value="<?= esc($customer['id']) ?>" <?= (string) old('pelanggan_id') === (string) $customer['id'] ? 'selected' : '' ?>><?= esc($customer['nama_pelanggan']) ?></option><?php endforeach ?></select>
    <label for="user_id">Petugas</label>
    <select id="user_id" name="user_id" required><option value="">-- Pilih Petugas --</option><?php foreach ($users as $user): ?><option value="<?= esc($user['id']) ?>" <?= (string) old('user_id') === (string) $user['id'] ? 'selected' : '' ?>><?= esc($user['nama']) ?> (<?= esc($user['username']) ?>)</option><?php endforeach ?></select>
    <h2>Daftar Buku</h2>
    <p class="muted">Pilih buku dan jumlahnya. Baris yang tidak digunakan boleh dikosongkan. Harga diambil dari data buku saat transaksi dibuat.</p>
    <table>
        <thead><tr><th>Buku</th><th>Jumlah</th></tr></thead>
        <tbody><?php for ($i = 0; $i < 5; $i++): ?>
            <tr><td><select name="buku_id[]"><option value="">-- Pilih Buku --</option><?php foreach ($books as $book): ?><option value="<?= esc($book['id']) ?>"><?= esc($book['kode_buku'] . ' - ' . $book['judul'] . ' | Stok: ' . $book['stok'] . ' | Rp ' . number_format((float) $book['harga'], 0, ',', '.')) ?></option><?php endforeach ?></select></td>
            <td><input type="number" name="jumlah[]" min="1" step="1" placeholder="Jumlah"></td></tr>
        <?php endfor ?></tbody>
    </table>
    <p class="actions"><button type="submit">Simpan Transaksi</button><a href="<?= site_url('penjualan') ?>">Kembali</a></p>
</form>
<?php endif ?>
<?= $this->endSection() ?>
