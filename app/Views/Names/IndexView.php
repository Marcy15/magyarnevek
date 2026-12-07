<h1><?= e($title) ?></h1>
<?php if ($route === 'names'): ?>
    <form method="get" action="index.php" class="quick-search">
        <input type="hidden" name="route" value="names/show">
        <label for="exact">Név keresése</label>
        <div class="inline">
            <input id="exact" name="name" placeholder="pl. István" required>
            <button type="submit">Megnyitás</button>
        </div>
    </form>
<?php endif; ?>
<section class="panel">
    <h2>Szűrés</h2>
    <form method="get" action="index.php">
        <input type="hidden" name="route" value="<?= e($route) ?>">
        <input type="hidden" name="submitted" value="1">
        <div class="filters">
            <?php if ($route === 'names'): ?>
                <label>Keresőszöveg<input name="search" value="<?= e(inputValue('search')) ?>" placeholder="pl. Anna"></label>
                <label>Keresés helye<select name="searchIn"><option value="name" <?= selected('searchIn', 'name') ?>>Név</option><option value="all" <?= selected('searchIn', 'all') ?>>Név és leírás</option></select></label>
                <label>Kezdőbetű<input name="firstLetter" maxlength="3" value="<?= e(inputValue('firstLetter')) ?>" placeholder="pl. Á"></label>
            <?php else: ?>
                <label>Keresőszöveg<input name="q" value="<?= e(inputValue('q')) ?>"></label>
                <label>Név kezdete<input name="nameStart" value="<?= e(inputValue('nameStart')) ?>"></label>
                <label>Név vége<input name="nameEnd" value="<?= e(inputValue('nameEnd')) ?>"></label>
                <label>Leírás tartalma<input name="descContains" value="<?= e(inputValue('descContains')) ?>"></label>
            <?php endif; ?>
            <?php require __DIR__ . '/../Components/CommonFilters.php'; ?>
            <?php if ($route === 'search'): ?>
                <label>Magánhangzók<input name="containVowels" value="<?= e(inputValue('containVowels')) ?>" placeholder="a,e"></label>
                <label>Mássalhangzók<input name="containConsonants" value="<?= e(inputValue('containConsonants')) ?>" placeholder="r,cs"></label>
                <label>Minimum szótag<input type="number" min="1" name="syllableMin" value="<?= e(inputValue('syllableMin')) ?>"></label>
                <label>Maximum szótag<input type="number" min="1" name="syllableMax" value="<?= e(inputValue('syllableMax')) ?>"></label>
                <label>Névnap kezdete (hó-nap)<input name="namedayFrom" value="<?= e(inputValue('namedayFrom')) ?>" placeholder="03-15"></label>
                <label>Névnap vége (hó-nap)<input name="namedayTo" value="<?= e(inputValue('namedayTo')) ?>" placeholder="08-20"></label>
            <?php endif; ?>
            <label>Találatok oldalanként<input type="number" name="limit" min="1" max="20" value="<?= e($params['limit']) ?>"></label>
        </div>
        <?php if ($route === 'search'): ?>
            <div class="checks">
                <?php foreach (['vhLow' => 'Mély hangrend', 'vhMixed' => 'Vegyes hangrend', 'vhHigh' => 'Magas hangrend', 'containVowelsOnly' => 'Csak a megadott magánhangzók', 'containConsonantsOnly' => 'Csak a megadott mássalhangzók'] as $key => $label): ?>
                    <label><input type="checkbox" name="<?= e($key) ?>" value="true" <?= checked($key) ?>> <?= e($label) ?></label>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="actions"><button type="submit">Keresés</button><a class="secondary" href="<?= e(linkTo($route)) ?>">Szűrők törlése</a></div>
    </form>
</section>
<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php elseif (!$submitted): ?>
    <p class="muted">A kereséshez adj meg legalább egy feltételt.</p>
<?php else: ?>
    <div class="list-heading"><h2>Találatok</h2><span><?= count($rows) ?> név ezen az oldalon</span></div>
    <?php if (!$rows): ?>
        <p>Nincs találat.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Név</th><th>Nem</th><th>Anyakönyvezhető</th><th>Eredetcsoport</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <?php $detail = linkTo('names/show', ['name' => $row['name'], 'from' => $route, 'page' => $page] + $params); ?>
                <tr><td><a class="name-link" href="<?= e($detail) ?>"><?= e($row['name']) ?></a></td><td><?= e(sexLabel($row['sex'] ?? null)) ?></td><td><?= e(certificateLabel($row['certificate'] ?? null)) ?></td><td><?= e($row['group'] ?? '–') ?></td><td><a href="<?= e($detail) ?>">Adatlap</a></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
    <div class="pagination">
        <?php if ($page > 1): ?><a class="secondary" href="<?= e(linkTo($route, $params + ['page' => $page - 1])) ?>">Előző</a><?php endif; ?>
        <span><?= $page ?>. oldal</span>
        <?php if ($next): ?><a class="secondary" href="<?= e(linkTo($route, $params + ['page' => $page + 1])) ?>">Következő</a><?php endif; ?>
    </div>
<?php endif; ?>
