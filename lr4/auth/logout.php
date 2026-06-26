<?php
session_start();

// Очищаем массив сессии
$_SESSION = [];

// Удаляем cookie сессии (если используется)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

// Полное уничтожение сессии
session_destroy();
header('Location: login.php');
exit;