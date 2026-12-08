<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

$error = '';
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Emri i përdoruesit ose fjalëkalimi është i gabuar.';
}
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hyrja e administratorit</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="admin-body">
<main class="admin-container login-box">
    <section class="panel">
        <h1>Paneli i administratorit</h1>
        <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <p><label for="username">Përdoruesi</label><input id="username" name="username" required autocomplete="username"></p>
            <p><label for="password">Fjalëkalimi</label><input id="password" name="password" type="password" required autocomplete="current-password"></p>
            <button type="submit">Hyr</button>
        </form>
    </section>
</main>
</body>
</html>
