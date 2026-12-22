<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>
<form method="post" action="<?= site_url($resource . ($isEdit ? '/' . $item['id'] . '/update' : '/store')) ?>">
    <?= csrf_field() ?>
    <?php foreach ($config['fields'] as $field): ?>
        <?php $name = $field['name']; $type = $field['type'] ?? 'text'; $value = old($name, $item[$name] ?? ''); ?>
        <label for="<?= esc($name) ?>"><?= esc($field['label']) ?></label>
        <?php if ($type === 'textarea'): ?>
            <textarea id="<?= esc($name) ?>" name="<?= esc($name) ?>"><?= esc($value) ?></textarea>
        <?php elseif ($type === 'select'): ?>
            <select id="<?= esc($name) ?>" name="<?= esc($name) ?>" <?= ($field['required'] ?? false) ? 'required' : '' ?>>
                <option value="">-- Pilih --</option>
                <?php foreach ($field['options'] as $optionValue => $optionLabel): ?>
                    <option value="<?= esc($optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>><?= esc($optionLabel) ?></option>
                <?php endforeach ?>
            </select>
        <?php else: ?>
            <input id="<?= esc($name) ?>" type="<?= esc($type) ?>" name="<?= esc($name) ?>" value="<?= $type === 'password' ? '' : esc($value) ?>" <?= ($field['required'] ?? false) && !($isEdit && $type === 'password') ? 'required' : '' ?> <?= $type === 'password' && $isEdit ? 'placeholder="Kosongkan jika tidak ingin mengubah password"' : '' ?>>
        <?php endif ?>
    <?php endforeach ?>
    <p class="actions"><button type="submit">Simpan</button><a href="<?= site_url($resource) ?>">Kembali</a></p>
</form>
<?= $this->endSection() ?>
