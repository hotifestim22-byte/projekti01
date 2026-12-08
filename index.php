<?php
require __DIR__ . '/includes/bootstrap.php';

$rows = $pdo->query(
    'SELECT c.id, c.name AS category_name, m.id AS item_id,
            m.name AS item_name, m.description, m.price, m.image_url
     FROM categories c
     LEFT JOIN menu_items m ON m.category_id = c.id
     ORDER BY c.id, m.name'
)->fetchAll();

$menu = [];
foreach ($rows as $row) {
    $menu[$row['id']]['name'] = $row['category_name'];
    if ($row['item_id'] !== null) {
        $menu[$row['id']]['items'][] = $row;
    }
}
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restoranti Digjital</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="public-body">
<nav class="public-nav" aria-label="Menuja kryesore">
    <a class="public-brand" href="index.php">
        <span class="brand-mark">R</span>
        <span>Restoranti Digjital</span>
    </a>
    <div class="nav-links">
        <?php foreach ($menu as $categoryId => $category): ?>
            <a href="#category-<?= (int) $categoryId ?>"><?= e($category['name']) ?></a>
        <?php endforeach; ?>
        <a class="nav-admin" href="admin/login.php">Admin</a>
    </div>
</nav>
<header class="hero">
    <div class="hero-content">
        <p class="eyebrow">Menuja e sotme</p>
        <h1>Për çdo moment,<br>një shije e veçantë</h1>
        <p>Zgjidh pjatën tënde dhe shijo cilësinë në çdo detaj.</p>
        <a class="hero-button" href="#menu">Shiko menunë</a>
    </div>
</header>
<main class="container" id="menu">
    <?php foreach ($menu as $categoryId => $category): ?>
        <section class="category" id="category-<?= (int) $categoryId ?>">
            <h2><?= e($category['name']) ?></h2>
            <div class="menu-grid">
                <?php foreach ($category['items'] ?? [] as $item): ?>
                    <article class="menu-card">
                        <?php if (!empty($item['image_url'])): ?>
                            <img class="menu-image" src="<?= e($item['image_url']) ?>"
                                 alt="<?= e($item['item_name']) ?>" loading="lazy">
                        <?php endif; ?>
                        <div>
                            <h3><?= e($item['item_name']) ?></h3>
                            <?php if ($item['description'] !== ''): ?>
                                <p><?= e($item['description']) ?></p>
                            <?php endif; ?>
                        </div>
                        <strong><?= number_format((float) $item['price'], 2, ',', '.') ?> €</strong>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>
<footer><a href="admin/login.php">Hyrja e administratorit</a></footer>
</body>
</html>