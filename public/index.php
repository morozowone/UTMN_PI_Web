<?php
require_once __DIR__ . '/../app/create_db.php';
require_once __DIR__ . '/../app/menu.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="catalog" id="catalog">
        <?= buildCategoryTree($pdo) ?>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
