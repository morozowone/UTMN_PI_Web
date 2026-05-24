<?php 
    # Задание 5: 
    $currentYear_A = date('Y');
    $currentYear_B = getdate()['year'];
    $currentYear_C = date_format(date_create(), 'Y');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/assets/styles/style.css">
    <title>Задание №5</title>
</head>
<body>
    <div class="result">
        <h2>Вывод текущего года тремя способами</h2>
        <p>Вариант 1: <?= $currentYear_A ?></p>
        <p>Вариант 2: <?= $currentYear_B ?></p>
        <p>Вариант 3: <?= $currentYear_C ?></p>
    </div>
</body>
</html>