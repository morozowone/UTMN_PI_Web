<?php 
    # Задание 2:
    $num = rand(0, 15);
    $row = "";

    switch ($num) {
        case 0:  $row .= "0 ";
        case 1:  $row .= "1 ";
        case 2:  $row .= "2 ";
        case 3:  $row .= "3 ";
        case 4:  $row .= "4 ";
        case 5:  $row .= "5 ";
        case 6:  $row .= "6 ";
        case 7:  $row .= "7 ";
        case 8:  $row .= "8 ";
        case 9:  $row .= "9 ";
        case 10: $row .= "10 ";
        case 11: $row .= "11 ";
        case 12: $row .= "12 ";
        case 13: $row .= "13 ";
        case 14: $row .= "14 ";
        case 15: $row .= "15";
            break;
        default:
            $row = "Что-то пошло не так";
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/assets/styles/style.css">
    <title>Задание 2</title>
</head>
<body>
    <div class="result">
        <h2>Задание №2</h2>
        <p>Начальное значение: <strong><?= $num ?></strong></p>
        <p>Последовательность: <?= $row ?></p>
    </div>
</body>
</html>