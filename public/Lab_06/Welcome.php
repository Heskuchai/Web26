<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вітаємо — MySQL Auth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="shell">
    <a class="brand" href="Welcome.php"><span class="brand-mark">U</span> users_db</a>
    <section class="card welcome-card">
        <div class="checkmark" aria-hidden="true">✓</div>
        <p class="eyebrow">АВТОРИЗАЦІЮ ПІДТВЕРДЖЕНО</p>
        <h1>Вітаємо, <?= e($_SESSION['username']) ?>!</h1>
        <p class="muted">Ця сторінка доступна лише авторизованим користувачам.</p>
        <form action="logout.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <button class="secondary" type="submit">Вийти з акаунта</button>
        </form>
    </section>
    <p class="footnote">Стан входу зберігається у захищеній сесії PHP</p>
</main>
</body>
</html>
