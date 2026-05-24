<?php 
    # Задание 4:
    function sum($val1, $val2) { return $val1 + $val2; }
    function sub($val1, $val2) { return $val1 - $val2; }
    function mul($val1, $val2) { return $val1 * $val2; }
    function div($val1, $val2) { return ($val2 != 0) ? $val1 / $val2 : "Ошибка!"; }

    function performAction($n1, $n2, $type) {
        switch ($type) {
            case "plus": return sum($n1, $n2);
            case "minus": return sub($n1, $n2);
            case "times": return mul($n1, $n2);
            case "split": return div($n1, $n2);
            default: return "Операция не найдена";
        }
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/assets/styles/style.css">
    <title>Задание №4</title>
</head>
<body>
    <div class="result">
        <h2>Математический универсальный модуль</h2>
        <p>20 + 4 = <?= performAction(20, 4, "plus") ?></p>
        <p>20 - 4 = <?= performAction(20, 4, "minus") ?></p>
        <p>20 * 4 = <?= performAction(20, 4, "times") ?></p>
        <p>20 / 4 = <?= performAction(20, 4, "split") ?></p>
    </div>
</body>
</html>