<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

$error = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!preg_match('/^.{1,50}$/usD', $username)) {
        $error = 'Ім’я користувача має містити від 1 до 50 символів.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $error = 'Введіть коректну електронну пошту довжиною до 100 символів.';
    } elseif (strlen($password) < 8) {
        $error = 'Пароль має містити щонайменше 8 символів.';
    } else {
        try {
            $statement = database()->prepare(
                'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            header('Location: index.php?registered=1');
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $error = 'Таке ім’я користувача або електронна пошта вже зареєстровані.';
            } else {
                error_log($exception->getMessage());
                http_response_code(500);
                $error = 'Не вдалося зберегти обліковий запис. Перевірте підключення до бази даних.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Реєстрація — MySQL Auth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="shell">
    <a class="brand" href="index.php"><span class="brand-mark">U</span> users_db</a>
    <section class="card">
        <p class="eyebrow">НОВИЙ ОБЛІКОВИЙ ЗАПИС</p>
        <h1>Створіть акаунт</h1>
        <p class="muted">Заповніть дані для реєстрації.</p>
        <?php if ($error !== ''): ?><p class="notice error"><?= e($error) ?></p><?php endif; ?>
        <form method="post" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <label for="username">Ім’я користувача</label>
            <input id="username" name="username" type="text" maxlength="50" autocomplete="username" value="<?= e($username) ?>" required>
            <label for="email">Електронна пошта</label>
            <input id="email" name="email" type="email" maxlength="100" autocomplete="email" value="<?= e($email) ?>" required>
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
            <p class="hint">Не менше 8 символів</p>
            <button type="submit">Зареєструватися <span aria-hidden="true">→</span></button>
        </form>
        <p class="switch">Вже маєте акаунт? <a href="index.php">Увійти</a></p>
    </section>
    <p class="footnote">Пароль зберігається лише у вигляді криптографічного хешу</p>
</main>
</body>
</html>
