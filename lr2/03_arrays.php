<?php
echo "<h1>Массивы</h1>";
$fruits = ["Яблоко", "Банан", "Груша"];
echo "Первый фрукт: " . $fruits[0] . "<br>";
$fruits[] = "Апельсин";
echo "Всего фруктов: " . count($fruits) . "<br>";
sort($fruits);
echo "Отсортировано: " . implode(", ", $fruits) . "<br>";
?>
<hr>
<a href="02_functions.php">Назад</a> | <a href="index.php">Меню</a> | <a href="04_strings.php">Далее</a>