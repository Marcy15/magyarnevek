<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> – Magyarnevek</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-inner">
            <a class="brand" href="<?= e(linkTo('names')) ?>">Magyarnevek</a>
            <nav>
                <a class="<?= $route === 'names' ? 'active' : '' ?>" href="<?= e(linkTo('names')) ?>">Nevek</a>
                <a class="<?= $route === 'search' ? 'active' : '' ?>" href="<?= e(linkTo('search')) ?>">Részletes keresés</a>
                <a class="<?= $route === 'stats' ? 'active' : '' ?>" href="<?= e(linkTo('stats')) ?>">Statisztika</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <?= $content ?>
    </main>
    <footer class="container">Adatforrás: <a href="https://magyarnevek.hu/">magyarnevek.hu</a></footer>
</body>
</html>
