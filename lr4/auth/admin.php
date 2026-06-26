<?php
session_start();

// 1. Проверка авторизации
if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

// 2. Таймаут сессии (15 минут бездействия)
$timeout = 900;
if (time() - ($_SESSION['logged_at'] ?? 0) > $timeout) {
    session_destroy();
    header('Location: login.php?expired=1');
    exit;
}

// Обновляем время активности
$_SESSION['logged_at'] = time();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Панель администратора</title></head>
<body>
    <h2>🛡️ Блок администратора</h2>
    <p>Добро пожаловать, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong></p>
    <p>Вы авторизованы через сессию PHP.</p>
    <hr>
    <p><em>Здесь размещаются функции управления сайтом.</em></p>
    <a href="logout.php">🚪 Выйти</a> | 
    <a href="../task1_counter.php">← К заданиям</a>
</body>
</html>