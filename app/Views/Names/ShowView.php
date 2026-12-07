<a class="back" href="<?= e(linkTo($backRoute, $backParams)) ?>">&larr; Vissza a listához</a>
<h1><?= e($title) ?></h1>
<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
    <form action="index.php" method="get" class="quick-search">
        <input type="hidden" name="route" value="names/show">
        <label for="exact">Név keresése (pontos név)</label>
        <div class="inline"><input id="exact" name="name" value="<?= e($name) ?>" required><button>Keresés</button></div>
    </form>
    <a href="<?= e(linkTo('names', ['search' => $name])) ?>">Keresés a névlistában</a>
<?php else: ?>
    <section class="panel detail">
        <h2>Alapadatok</h2>
        <dl>
            <dt>Név</dt><dd><?= e($data['name'] ?? $name) ?></dd>
            <dt>Nem</dt><dd><?= e(sexLabel($data['sex'] ?? null)) ?></dd>
            <dt>Anyakönyvezhető</dt><dd><?= e(certificateLabel($data['certificate'] ?? null)) ?></dd>
            <dt>Kiejtés / szótagolás</dt><dd><?= e($data['phonetic'] ?? '–') ?></dd>
            <dt>Eredetcsoport</dt><dd><?= e($data['group'] ?? '–') ?></dd>
        </dl>
        <h3>Leírás</h3><p class="description"><?= e($data['description'] ?? 'Nincs leírás.') ?></p>
        <h3>Angol leírás</h3><p class="description"><?= e($data['descriptionEnglish'] ?? 'Nincs angol leírás.') ?></p>
    </section>
    <section class="panel detail">
        <h2>Névnapok</h2>
        <?php if ($daysError): ?><p class="error"><?= e($daysError) ?></p>
        <?php elseif (empty($days['dates'])): ?><p>Nincs megadott névnap.</p>
        <?php else: ?>
            <div class="table-wrap"><table><thead><tr><th>Magyar dátum</th><th>Angol dátum</th><th>Hónap-nap</th><th>Fő névnap</th></tr></thead><tbody>
                <?php foreach ($days['dates'] as $day): ?>
                    <tr><td><?= e($day['hu'] ?? '–') ?></td><td><?= e($day['en'] ?? '–') ?></td><td><?= e($day['iso'] ?? '–') ?></td><td><?= e(certificateLabel($day['main'] ?? null)) ?></td></tr>
                <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
    <section class="panel detail">
        <h2>Történelmi névformák</h2>
        <?php if ($formsError): ?><p class="error"><?= e($formsError) ?></p>
        <?php else: ?>
            <dl>
                <dt>Alapnév</dt><dd><?= e($forms['baseName'] ?? $name) ?></dd>
                <?php foreach (['latin' => 'Latin', 'cyrillic' => 'Cirill', 'greek' => 'Görög'] as $key => $label): ?>
                    <dt><?= e($label) ?></dt><dd><?= e(!empty($forms['forms'][$key]) ? implode(', ', $forms['forms'][$key]) : '–') ?></dd>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    </section>
    <a class="secondary" href="<?= e(linkTo('stats', ['name' => $name, 'submitted' => 1])) ?>">A név statisztikái</a>
<?php endif; ?>
