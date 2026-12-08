<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (isset($_SESSION['user_id'])) {
    header('Location: Welcome.php');
    exit;
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вхід - MySQL Auth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="shell">
    <a class="brand" href="index.php"><span class="brand-mark">U</span> users_db</a>
    <section class="card">
        <p class="eyebrow">ОСОБИСТИЙ КАБІНЕТ</p>
        <h1>З поверненням</h1>
        <p class="muted">Увійдіть, щоб продовжити.</p>
        <?php if (isset($_GET['registered'])): ?>
            <p class="notice success">Обліковий запис створено. Тепер можна увійти.</p>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <p class="notice error">Неправильне ім’я користувача або пароль.</p>
        <?php endif; ?>
        <form action="login.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <label for="username">Ім’я користувача</label>
            <input id="username" name="username" type="text" maxlength="50" autocomplete="username" required>
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit">Увійти <span aria-hidden="true">→</span></button>
        </form>
        <p class="switch">Ще не маєте облікового запису? <a href="register.php">Зареєструватися</a></p>
    </section>
    <p class="footnote">Дані облікового запису зберігаються у MySQL</p>
</main>
</body>
</html>
