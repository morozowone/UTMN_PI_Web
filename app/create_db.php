<?php
require_once __DIR__ . '/db.php';

// Создаём таблицу категорий, если её нет
$pdo->exec("
    CREATE TABLE IF NOT EXISTS categories (
        id        INT AUTO_INCREMENT PRIMARY KEY,
        title     VARCHAR(255) NOT NULL,
        parent_id INT          DEFAULT NULL,
        FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// Заполняем таблицу только при первом запуске
$rowCount = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

if ($rowCount === 0) {
    // Корневой раздел
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Каталог товаров', NULL)");
    $rootId = (int) $pdo->lastInsertId();

    // Разделы первого уровня
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Мойки', $rootId)");
    $sinksId = (int) $pdo->lastInsertId();

    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Фильтры', $rootId)");
    $filtersId = (int) $pdo->lastInsertId();

    // Подразделы «Мойки»
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Ulgran', $sinksId)");
    $ulgranSinksId = (int) $pdo->lastInsertId();

    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Vigro Mramor', $sinksId)");

    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Handmade', $sinksId)");
    $handmadeId = (int) $pdo->lastInsertId();

    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Vigro Glass', $sinksId)");

    // Листья «Ulgran» (Мойки)
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Smth', $ulgranSinksId)");
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Smth', $ulgranSinksId)");

    // Листья «Handmade»
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Smth', $handmadeId)");
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Smth', $handmadeId)");

    // Подразделы «Фильтры»
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Ulgran', $filtersId)");
    $ulgranFiltersId = (int) $pdo->lastInsertId();

    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Vigro Mramor', $filtersId)");

    // Листья «Ulgran» (Фильтры)
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Smth', $ulgranFiltersId)");
    $pdo->exec("INSERT INTO categories (title, parent_id) VALUES ('Smth', $ulgranFiltersId)");
}
