<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>Dashboard Sistem Penjualan Buku</h1>
<p>Aplikasi pengelolaan data buku dan transaksi penjualan berbasis CodeIgniter 4 dan PostgreSQL.</p>
<div class="cards">
    <div class="card">Jumlah Buku<strong><?= esc($jumlahBuku) ?></strong></div>
    <div class="card">Kategori<strong><?= esc($jumlahKategori) ?></strong></div>
    <div class="card">Pelanggan<strong><?= esc($jumlahPelanggan) ?></strong></div>
    <div class="card">Transaksi Selesai<strong><?= esc($jumlahPenjualan) ?></strong></div>
</div>
<h2>Ringkasan Penjualan</h2>
<p>Total penjualan yang selesai: <strong>Rp <?= number_format((float) $totalPenjualan, 0, ',', '.') ?></strong></p>
<p class="muted">Gunakan menu di atas untuk mengelola data master, buku, pelanggan, pengguna, dan transaksi.</p>
<?= $this->endSection() ?>
