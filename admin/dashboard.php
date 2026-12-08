<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'save_item') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $priceText = trim((string) ($_POST['price'] ?? ''));
        $imageUrl = trim((string) ($_POST['image_url'] ?? ''));

        if ($name === '') {
            $error = 'Emri i artikullit nuk mund të jetë bosh.';
        } elseif (!$categoryId) {
            $error = 'Zgjidh një kategori.';
        } elseif (!is_numeric($priceText) || (float) $priceText < 0) {
            $error = 'Çmimi duhet të jetë një numër jo negativ.';
        } else {
            $category = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
            $category->execute([$categoryId]);
            if (!$category->fetch()) {
                $error = 'Kategoria e zgjedhur nuk ekziston.';
            } else {
                if ($id) {
                    $stmt = $pdo->prepare(
                        'UPDATE menu_items SET category_id = ?, name = ?, description = ?, price = ?, image_url = ? WHERE id = ?'
                    );
                    $stmt->execute([$categoryId, $name, $description, $priceText, $imageUrl, $id]);
                    flash('Artikulli u ndryshua.');
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO menu_items (category_id, name, description, price, image_url) VALUES (?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([$categoryId, $name, $description, $priceText, $imageUrl]);
                    flash('Artikulli u shtua.');
                }
                header('Location: dashboard.php');
                exit;
            }
        }
    } elseif ($action === 'delete_item') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare('DELETE FROM menu_items WHERE id = ?');
            $stmt->execute([$id]);
            flash('Artikulli u fshi.');
            header('Location: dashboard.php');
            exit;
        }
    }
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$items = $pdo->query(
    'SELECT m.id, m.name, m.description, m.price, m.image_url, c.name AS category_name, m.category_id
     FROM menu_items m
     JOIN categories c ON c.id = m.category_id
     ORDER BY c.name, m.name'
)->fetchAll();

$editItem = null;
if (isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId) {
        $stmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = ?');
        $stmt->execute([$editId]);
        $editItem = $stmt->fetch() ?: null;
    }
}
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paneli i administratorit</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="admin-body">
<nav class="admin-nav">
    <a class="brand" href="dashboard.php">Menaxhimi i menusë</a>
    <a href="../index.php" target="_blank">Shiko menunë</a>
    <a href="categories.php">Kategoritë</a>
    <a href="logout.php">Dil</a>
</nav>
<main class="admin-container">
    <?php if ($message = flash()) : ?>
        <p class="flash"><?= e($message) ?></p>
    <?php endif; ?>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

    <section class="panel">
        <h2><?= $editItem ? 'Ndrysho artikullin' : 'Shto artikull' ?></h2>
        <form method="post" class="grid-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_item">
            <input type="hidden" name="id" value="<?= $editItem ? (int) $editItem['id'] : '' ?>">
            <div>
                <label for="name">Emri</label>
                <input id="name" name="name" required maxlength="150"
                       value="<?= e((string) ($editItem['name'] ?? '')) ?>">
            </div>
            <div>
                <label for="category_id">Kategoria</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Zgjidh kategorinë</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"
                            <?= $editItem && (int) $editItem['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="price">Çmimi (€)</label>
                <input id="price" name="price" type="number" step="0.01" min="0" required
                       value="<?= e((string) ($editItem['price'] ?? '')) ?>">
            </div>
            <div style="grid-column: 1 / -1">
                <label for="image_url">Linku i fotos (opsional)</label>
                <input id="image_url" name="image_url" type="url" maxlength="500"
                       placeholder="https://example.com/foto.jpg"
                       value="<?= e((string) ($editItem['image_url'] ?? '')) ?>">
            </div>
            <div style="grid-column: 1 / -1">
                <label for="description">Përshkrimi</label>
                <textarea id="description" name="description" maxlength="500"><?= e((string) ($editItem['description'] ?? '')) ?></textarea>
            </div>
            <div>
                <button type="submit">Ruaj</button>
                <?php if ($editItem): ?><a class="button secondary" href="dashboard.php">Anulo</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Artikujt</h2>
        <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Emri</th><th>Kategoria</th><th>Çmimi</th><th>Veprimet</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['name']) ?></td>
                    <td><?= e($item['category_name']) ?></td>
                    <td><?= number_format((float) $item['price'], 2, ',', '.') ?> €</td>
                    <td>
                        <div class="actions">
                            <a class="button" href="?edit=<?= (int) $item['id'] ?>">Ndrysho</a>
                            <form method="post" onsubmit="return confirm('Je i sigurt që do ta fshish këtë artikull?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_item">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="secondary">Fshi</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>
</body>
</html>
