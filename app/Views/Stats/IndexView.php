<h1>Névstatisztika</h1>
<section class="panel">
    <h2>Szűrés</h2>
    <form action="index.php" method="get">
        <input type="hidden" name="route" value="stats">
        <input type="hidden" name="submitted" value="1">
        <div class="filters">
            <label>Név vagy nevek<input name="name" value="<?= e(inputValue('name')) ?>" placeholder="Anna,Péter"></label>
            <label>Év vagy évintervallum<input name="year" value="<?= e(inputValue('year')) ?>" placeholder="2020 vagy 1995-1999"></label>
            <label>Összehasonlítandó évek<input name="compare" value="<?= e(inputValue('compare')) ?>" placeholder="2020,2021"></label>
            <label>Nem<select name="sex"><option value="">Mindegy</option><?php foreach ([1 => 'Férfi', 2 => 'Női', 3 => 'Uniszex'] as $value => $label): ?><option value="<?= $value ?>" <?= selected('sex', $value) ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
            <label>Találatok száma<input type="number" name="limit" min="1" max="20" value="<?= e($params['limit']) ?>"></label>
        </div>
        <div class="actions"><button>Lekérdezés</button><a class="secondary" href="<?= e(linkTo('stats')) ?>">Szűrők törlése</a></div>
    </form>
</section>
<?php if ($error): ?><p class="error"><?= e($error) ?></p>
<?php elseif ($submitted): ?>
    <h2>Eredmények</h2>
    <?php if (!$rows): ?><p>Nincs találat.</p><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Név</th><th>Év</th><th>Első utónév</th><th>Második utónév</th><th>Nem</th></tr></thead><tbody>
        <?php foreach ($rows as $row): ?>
            <?php $back = $params; $back['statsName'] = $back['name'] ?? ''; unset($back['name']); ?>
            <tr><td><a class="name-link" href="<?= e(linkTo('names/show', ['name' => $row['name'], 'from' => 'stats'] + $back)) ?>"><?= e($row['name']) ?></a></td><td><?= e($row['year'] ?? '–') ?></td><td><?= e($row['first'] ?? '–') ?></td><td><?= e($row['middle'] ?? '–') ?></td><td><?= e(sexLabel($row['sex'] ?? null)) ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
<?php else: ?><p class="muted">A statisztikák megjelenítéséhez indíts lekérdezést.</p><?php endif; ?>
