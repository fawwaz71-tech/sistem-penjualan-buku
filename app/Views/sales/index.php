<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>Data Penjualan</h1>
<p><a class="button" href="<?= site_url('penjualan/create') ?>">Tambah Transaksi</a></p>
<?php if (empty($sales)): ?><p>Belum ada transaksi penjualan.</p><?php else: ?>
<table>
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Petugas</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody><?php foreach ($sales as $sale): ?>
        <tr>
            <td><?= esc($sale['kode_penjualan']) ?></td><td><?= esc($sale['tanggal_penjualan']) ?></td>
            <td><?= esc($sale['nama_pelanggan']) ?></td><td><?= esc($sale['nama_petugas']) ?></td>
            <td>Rp <?= number_format((float) $sale['total'], 0, ',', '.') ?></td><td><?= esc(ucfirst($sale['status'])) ?></td>
            <td><a href="<?= site_url('penjualan/' . $sale['id']) ?>">Detail</a></td>
        </tr>
    <?php endforeach ?></tbody>
</table>
<?php endif ?>
<?= $this->endSection() ?>
