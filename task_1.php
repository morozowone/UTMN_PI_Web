<?php
    # Задание 1: Операции над числами
    $a = 1000; 
    $b = -50; 

    // Используем логику для определения типа операции
    if ($a >= 0 && $b >= 0) {
        $operation = "разность";
        $result = $a - $b;
    } elseif ($a < 0 && $b < 0) {
        $operation = "произведение";
        $result = $a * $b;
    } else {
        $operation = "сумма";
        $result = $a + $b;
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 1</title>
    <style>
        .task-card {
            font-family: sans-serif;
            background: #f4f7f6;
            border-left: 5px solid #2ecc71;
            padding: 20px;
            max-width: 400px;
            margin: 20px auto;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="task-card">
        <h2>Математический результат</h2>
        <p>Числа: <strong><?= $a ?></strong> и <strong><?= $b ?></strong></p>
        <p>Выполненная операция (<?= $operation ?>):</p>
        <h1 style="color: #2ecc71;"><?= $result ?></h1>
    </div>
</body>
</html>