<?php
echo "<h1>Строки</h1>";
$text = "Привет Мир";
echo "Длина строки: " . strlen($text) . " символов<br>";
echo "Верхний регистр: " . strtoupper($text) . "<br>";
echo "Нижний регистр: " . strtolower($text) . "<br>";
$newText = str_replace("Мир", "PHP", $text);
echo "Замена: " . $newText . "<br>";
?>
<hr>
<a href="03_arrays.php">Назад</a> | <a href="index.php">Меню</a> | <a href="05_math_date.php">Далее</a>