<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Sistem Penjualan Buku') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 28px; color: #222; background: #fff; }
        h1 { margin-top: 0; }
        .nav { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 18px; }
        .nav a, a { color: #06c; text-decoration: none; }
        .nav a:hover, a:hover { text-decoration: underline; }
        hr { border: 0; border-top: 1px solid #ddd; margin-bottom: 22px; }
        table { border-collapse: collapse; width: 100%; margin: 14px 0; }
        th, td { border: 1px solid #ccc; padding: 9px; text-align: left; vertical-align: top; }
        th { background: #eee; }
        input, select, textarea { width: 100%; max-width: 520px; padding: 8px; border: 1px solid #aaa; border-radius: 3px; font: inherit; }
        textarea { min-height: 82px; }
        label { display: block; margin: 12px 0 5px; font-weight: bold; }
        button, .button { display: inline-block; padding: 8px 12px; border: 1px solid #888; border-radius: 3px; background: #f3f3f3; color: #222; cursor: pointer; font: inherit; text-decoration: none; }
        button:hover, .button:hover { background: #e8e8e8; text-decoration: none; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .actions form { display: inline; margin: 0; }
        .flash { padding: 10px 12px; margin: 10px 0 16px; border: 1px solid #ccc; }
        .success { color: #176b2c; background: #f2fff5; }
        .error { color: #a00; background: #fff5f5; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin: 18px 0; }
        .card { border: 1px solid #ccc; padding: 14px; }
        .card strong { display: block; font-size: 24px; margin-top: 8px; }
        .muted { color: #666; }
        @media (max-width: 650px) { body { margin: 14px; } table { font-size: 13px; } th, td { padding: 6px; } }
    </style>
</head>
<body>
    <div class="nav">
        <a href="<?= site_url('/') ?>">Dashboard</a>
        <a href="<?= site_url('buku') ?>">Buku</a>
        <a href="<?= site_url('kategori') ?>">Kategori</a>
        <a href="<?= site_url('penulis') ?>">Penulis</a>
        <a href="<?= site_url('penerbit') ?>">Penerbit</a>
        <a href="<?= site_url('pelanggan') ?>">Pelanggan</a>
        <a href="<?= site_url('users') ?>">Pengguna</a>
        <a href="<?= site_url('penjualan') ?>">Penjualan</a>
        <a href="<?= site_url('trash') ?>">Restore Data</a>
    </div>
    <hr>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="flash success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="flash error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</body>
</html>
