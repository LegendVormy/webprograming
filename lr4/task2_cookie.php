<?php
// Cookie нельзя установить после вывода HTML, поэтому всё в начале
$cookie_name = 'last_visit';
$expiry = time() + (30 * 24 * 3600); // 30 дней

if (!isset($_COOKIE[$cookie_name])) {
    // Флаги httponly, secure, samesite повышают безопасность
    setcookie($cookie_name, date('Y-m-d H:i:s'), [
        'expires' => $expiry,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    $last_visit = 'Это ваш первый визит';
} else {
    $last_visit = htmlspecialchars($_COOKIE[$cookie_name]);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Задание 2: Cookies</title></head>
<body>
    <h2>Трекер посещений (cookie)</h2>
    <p>Ваш прошлый визит: <strong><?= $last_visit ?></strong></p>
    <p><em>Cookie сохраняется в браузере на 30 дней даже после закрытия вкладок.</em></p>
    <a href="task1_counter.php">← К заданию 1</a> | 
    <a href="auth/login.php">Перейти к заданию 3 (Авторизация)</a>
</body>
</html>