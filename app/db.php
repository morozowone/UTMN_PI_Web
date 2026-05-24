<?php

$dbHost   = 'MySQL-8.0';
$dbName   = 'lesson-20';
$dbUser   = 'root';
$dbPass   = '';

try {
    $pdo = new PDO("mysql:host=$dbHost", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbName`");

} catch (PDOException $e) {
    http_response_code(500);
    die('Не удалось подключиться к базе данных: ' . $e->getMessage());
}
