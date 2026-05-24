<?php
require_once __DIR__ . '/../cfg/bootstrap.php';

if (empty($_GET['path'])) {
    http_response_code(400);
    exit('Путь к файлу не указан.');
}

serveImage($_GET['path']);
