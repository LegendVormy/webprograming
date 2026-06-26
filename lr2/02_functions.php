<?php
echo "<h1>Функции</h1>";
function sayHi() { echo "Привет из функции!<br>"; }
sayHi();
function sum($x, $y) { return $x + $y; }
echo "Сумма 5 и 3: " . sum(5, 3) . "<br>";
function power($n, $step = 2) { return pow($n, $step); }
echo "5^2 = " . power(5) . "<br>";
echo "2^3 = " . power(2, 3) . "<br>";
?>
<hr>
<a href="01_types_ops.php">Назад</a> | <a href="index.php">Меню</a> | <a href="03_arrays.php">Далее</a>