<?php
// Запустите этот файл 1 раз в браузере, скопируйте результат и вставьте в login.php
$plain_password = 'admin123'; // ВАШ ПАРОЛЬ ДЛЯ АДМИНКИ
echo 'Хеш для пароля: ' . password_hash($plain_password, PASSWORD_DEFAULT);
?>