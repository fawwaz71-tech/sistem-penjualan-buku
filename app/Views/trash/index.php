<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Restore Data</h1>
<p>Kelola data yang telah dihapus sementara.</p>

<?php foreach ($trash as $resource => $config): ?>

    <h2><?= esc($config['title']) ?></h2>

    <?php if (empty($config['rows'])): ?>

        <p>Belum ada data yang dihapus.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <?php foreach ($config['fields'] as $field): ?>
                        <th>
                            <?= esc(ucwords(str_replace('_', ' ', $field))) ?>
                        </th>
                    <?php endforeach; ?>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($config['rows'] as $row): ?>
                    <tr>
                        <?php foreach ($config['fields'] as $field): ?>
                            <td><?= esc($row[$field] ?? '-') ?></td>
                        <?php endforeach; ?>
                        <td>
                            <div style="display: flex; gap: 8px; align-items: center;">

                                <form action="<?= site_url("trash/$resource/{$row['id']}/restore") ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit">Pulihkan</button>
                                </form>

                                <form
                                    action="<?= site_url("trash/$resource/{$row['id']}/delete-permanent") ?>"
                                    method="post"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini secara permanen?')">
                                    <?= csrf_field() ?>
                                    <button type="submit">Hapus Permanen</button>
                                </form>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

    <hr>

<?php endforeach; ?>
<?= $this->endSection() ?>