<?php
session_start();

// Если уже авторизован → сразу в админку
if (isset($_SESSION['admin_logged'])) {
    header('Location: admin.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $valid_hash = password_hash('12345', PASSWORD_DEFAULT); 

    // Проверяем логин и хеш пароля
    if ($login === 'admin' && password_verify($pass, $valid_hash)) {
        session_regenerate_id(true); // Защита от фиксации сессии
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_name']   = $login;
        $_SESSION['logged_at']    = time();
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Вход в админку</title></head>
<body>
    <h2>Авторизация</h2>
    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="login" placeholder="Логин" required><br><br>
        <input type="password" name="password" placeholder="Пароль" required><br><br>
        <button type="submit">Войти</button>
    </form>
    <br>
    <a href="../task2_cookie.php">← Вернуться к заданиям</a>
</body>
</html>