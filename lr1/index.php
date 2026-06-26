<?php
// === 1. Переменные ===
$name = "Артур";
$age = 18;

// === 2. Константы ===
define("COURSE", "Основы PHP");
const YEAR = 2026;

// === 3. Вывод через echo ===
echo "Привет, " . $name . "!<br>";
echo "Тебе $age лет.<br>";

// === 4. Вывод через print ===
print "Ты изучаешь: " . COURSE . "<br>";
print "Год обучения: " . YEAR . "<br>";
?><hr>
<p><a href="info.php">Посмотреть информацию о сервере (phpinfo)</a></p>