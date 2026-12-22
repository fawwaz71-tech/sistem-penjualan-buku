<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>Detail Penjualan</h1>
<table>
    <tr><th>Kode Penjualan</th><td><?= esc($sale['kode_penjualan']) ?></td></tr>
    <tr><th>Tanggal</th><td><?= esc($sale['tanggal_penjualan']) ?></td></tr>
    <tr><th>Pelanggan</th><td><?= esc($sale['nama_pelanggan']) ?></td></tr>
    <tr><th>Petugas</th><td><?= esc($sale['nama_petugas']) ?></td></tr>
    <tr><th>Status</th><td><?= esc(ucfirst($sale['status'])) ?></td></tr>
    <tr><th>Total</th><td>Rp <?= number_format((float) $sale['total'], 0, ',', '.') ?></td></tr>
</table>
<h2>Rincian Buku</h2>
<table><thead><tr><th>Kode</th><th>Judul</th><th>Jumlah</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead><tbody>
<?php foreach ($details as $detail): ?><tr>
    <td><?= esc($detail['kode_buku']) ?></td><td><?= esc($detail['judul']) ?></td><td><?= esc($detail['jumlah']) ?></td>
    <td>Rp <?= number_format((float) $detail['harga_satuan'], 0, ',', '.') ?></td>
    <td>Rp <?= number_format((float) $detail['subtotal'], 0, ',', '.') ?></td>
</tr><?php endforeach ?>
</tbody></table>
<div class="actions">
    <a href="<?= site_url('penjualan') ?>">Kembali</a>
    <?php if ($sale['status'] === 'selesai'): ?>
        <form method="post" action="<?= site_url('penjualan/' . $sale['id'] . '/batal') ?>" onsubmit="return confirm('Batalkan transaksi ini? Stok akan dikembalikan.')">
            <?= csrf_field() ?><button type="submit">Batalkan Transaksi</button>
        </form>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
