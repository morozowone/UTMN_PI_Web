<?php 
    # Задание 6:
    function exponentiation($base, $degree) {
        // Базовый случай: любое число в степени 0 равно 1
        if ($degree === 0) {
            return 1;
        }
        // Рекурсивный вызов: умножаем число на результат вызова функции с уменьшенной степенью
        return $base * exponentiation($base, $degree - 1);
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/assets/styles/style.css">
    <title>Задание №6</title>
</head>
<body>
    <div class="result">
        <h2>Рекурсия: возведение в степень</h2>
        <p>Результат вычисления 4 в степени 2: <strong><?= exponentiation(4, 2) ?></strong></p>
    </div>
</body>
</html>