<label>Nem
    <select name="sex">
        <option value="">Mindegy</option>
        <?php foreach ([1 => 'Férfi', 2 => 'Női', 3 => 'Uniszex'] as $value => $label): ?>
            <option value="<?= $value ?>" <?= selected('sex', $value) ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
</label>
<label>Anyakönyvezhető
    <select name="certificate">
        <option value="">Mindegy</option>
        <option value="true" <?= selected('certificate', 'true') ?>>Igen</option>
        <option value="false" <?= selected('certificate', 'false') ?>>Nem</option>
    </select>
</label>
<label>Eredetcsoport
    <select name="group">
        <option value="">Összes</option>
        <?php foreach ([0, 1, 2, 3, 4, 100, 200] as $value): ?>
            <option value="<?= $value ?>" <?= selected('group', $value) ?>><?= $value ?></option>
        <?php endforeach; ?>
    </select>
</label>
