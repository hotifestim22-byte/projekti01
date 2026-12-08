<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $name = trim((string) ($_POST['name'] ?? ''));

    if ($action === 'save_category') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($name === '') {
            $error = 'Emri i kategorisë nuk mund të jetë bosh.';
        } else {
            if ($id) {
                $stmt = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
                $stmt->execute([$name, $id]);
                flash('Kategoria u ndryshua.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
                try {
                    $stmt->execute([$name]);
                    flash('Kategoria u shtua.');
                } catch (PDOException $e) {
                    $error = 'Kjo kategori ekziston tashmë.';
                }
            }
            if (!$error) {
                header('Location: categories.php');
                exit;
            }
        }
    } elseif ($action === 'delete_category') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $count = $pdo->prepare('SELECT COUNT(*) FROM menu_items WHERE category_id = ?');
            $count->execute([$id]);
            if ((int) $count->fetchColumn() > 0) {
                $error = 'Kategoria nuk mund të fshihet sepse ka artikuj.';
            } else {
                $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
                $stmt->execute([$id]);
                flash('Kategoria u fshi.');
                header('Location: categories.php');
                exit;
            }
        }
    }
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$editCategory = null;
if (isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId) {
        $stmt = $pdo->prepare('SELECT id, name FROM categories WHERE id = ?');
        $stmt->execute([$editId]);
        $editCategory = $stmt->fetch() ?: null;
    }
}
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategoritë</title>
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
    <?php if ($message = flash()) : ?><p class="flash"><?= e($message) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <section class="panel">
        <h2><?= $editCategory ? 'Ndrysho kategorinë' : 'Shto kategori' ?></h2>
        <form method="post" class="grid-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_category">
            <input type="hidden" name="id" value="<?= $editCategory ? (int) $editCategory['id'] : '' ?>">
            <div>
                <label for="category-name">Emri i kategorisë</label>
                <input id="category-name" name="name" required maxlength="100"
                       value="<?= e((string) ($editCategory['name'] ?? '')) ?>">
            </div>
            <div><button type="submit">Ruaj</button>
                <?php if ($editCategory): ?><a class="button secondary" href="categories.php">Anulo</a><?php endif; ?>
            </div>
        </form>
    </section>
    <section class="panel">
        <h2>Lista e kategorive</h2>
        <table>
            <thead><tr><th>Emri</th><th>Veprimet</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= e($category['name']) ?></td>
                    <td>
                        <div class="actions">
                            <a class="button" href="?edit=<?= (int) $category['id'] ?>">Ndrysho</a>
                            <form method="post" onsubmit="return confirm('Je i sigurt që do ta fshish kategorinë?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_category">
                                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                <button type="submit" class="secondary">Fshi</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
