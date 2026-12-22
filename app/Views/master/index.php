<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1>Data <?= esc($config['title']) ?></h1>
<p><a class="button" href="<?= site_url($resource . '/create') ?>">Tambah <?= esc($config['title']) ?></a></p>
<?php if (empty($rows)): ?>
    <p>Belum ada data.</p>
<?php else: ?>
<table>
    <thead><tr><th>ID</th><?php foreach ($fields as $field): ?><th><?= esc($field['label']) ?></th><?php endforeach ?><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= esc($row['id']) ?></td>
            <?php foreach ($fields as $field): ?><td><?= esc($row[$field['name']] ?? '-') ?></td><?php endforeach ?>
            <td><div class="actions">
                <a href="<?= site_url($resource . '/' . $row['id'] . '/edit') ?>">Ubah</a>
                <form method="post" action="<?= site_url($resource . '/' . $row['id'] . '/delete') ?>" onsubmit="return confirm('Hapus data ini?')">
                    <?= csrf_field() ?>
                    <button type="submit">Hapus</button>
                </form>
            </div></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php endif ?>
<?= $this->endSection() ?>
