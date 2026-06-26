<?php
echo "<h1>Математика и Дата</h1>";
echo "Округление 3.8: " . round(3.8) . "<br>";
echo "Корень из 16: " . sqrt(16) . "<br>";
echo "Сегодня: " . date("d.m.Y") . "<br>";
echo "Время: " . date("H:i:s") . "<br>";
$now = time();
echo "Unix время: " . $now . "<br>";
?>
<hr>
<a href="04_strings.php">Назад</a> | <a href="index.php">Меню</a>