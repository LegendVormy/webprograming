<?php
echo "<h1>Типы и Операторы</h1>";
$a = 10; $b = 5.5; $text = "PHP";
echo "Пример 1: Тип a=" . gettype($a) . ", Тип b=" . gettype($b) . "<br>";
echo "Пример 2: Сумма 10 + 5 = " . ($a + 5) . "<br>";
echo "Пример 2: Произведение 10 * 2 = " . ($a * 2) . "<br>";
$res = ($a > $b) ? "да" : "нет";
echo "Пример 3: 10 больше 5.5? Ответ: " . $res . "<br>";
?>
<hr>
<a href="05_math_date.php">Назад</a> | <a href="index.php">Меню</a> | <a href="02_functions.php">Далее</a>