<?php 
    # Задание 3:
    function getSum($x, $y) {
        return $x + $y;
    }

    function getDiff($x, $y) {
        return $x - $y;
    }

    function getMult($x, $y) {
        return $x * $y;
    }

    function getDiv($x, $y) {
        return ($y != 0) ? $x / $y : "На ноль делить нельзя!";
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/assets/styles/style.css">
    <title>Задание №3</title>
</head>
<body>
    <div class="result">
        <h2>Математические операции</h2>
        <ul>
            <li>Сумма чисел 123 и 324: <?= getSum(123, 324) ?></li>
            <li>Разность чисел 324 и 123: <?= getDiff(324, 123) ?></li>
            <li>Произведение 32 и 12: <?= getMult(32, 12) ?></li>
            <li>Частное 9999 и 3333: <?= getDiv(9999, 3333) ?></li>
        </ul>
    </div>
</body>
</html>