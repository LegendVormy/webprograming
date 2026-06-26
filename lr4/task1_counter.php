<?php
// Сессия должна стартовать ДО любого вывода в браузер
session_start();

// Инициализация счётчика
if (!isset($_SESSION['page_views'])) {
    $_SESSION['page_views'] = 0;
}
$_SESSION['page_views']++;
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Задание 1: Сессии</title></head>
<body>
    <h2>Счётчик просмотров (сессия)</h2>
    <p>Вы открыли эту страницу <strong><?= (int)$_SESSION['page_views'] ?></strong> раз(а) за текущую сессию.</p>
    <p><em>Сессия живёт, пока открыт браузер или до таймаута на сервере.</em></p>
    <a href="?">Обновить страницу</a> | 
    <a href="task2_cookie.php">Перейти к заданию 2 (Cookies)</a>
</body>
</html>