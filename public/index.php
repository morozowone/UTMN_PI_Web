<?php
require_once __DIR__ . '/../cfg/bootstrap.php';

session_start();

$page = $_GET['page'] ?? 'home';
$data = [];

switch ($page) {

    case 'home':
        $data['title'] = 'Главная';
        break;

    case 'catalog':
        $data['title']    = 'Каталог';
        $data['products'] = getProducts();
        break;

    case 'gallery':
        $data['title'] = 'Галерея';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['photo'])) {
            $uploadMsg = savePhoto($_FILES['photo']);
            $_SESSION['flash'] = $uploadMsg;
            header('Location: /?page=gallery');
            exit;
        }

        if (isset($_SESSION['flash'])) {
            $data['flash'] = $_SESSION['flash'];
            unset($_SESSION['flash']);
        }

        $smallDir = ROOT . '/images/small/';
        $data['photos'] = array_values(array_diff(scandir($smallDir), ['.', '..']));

        writeRequestLog();
        break;

    case 'reports':
        $data['title'] = 'Отчёты';
        $data['docs']  = listDocuments();
        $data['notice'] = 'Документы загружены';
        debugLog($data, 'reports');
        break;

    case 'about':
        $data['title'] = 'О нас';
        $data['phone'] = '+7 (999) 123-45-67';
        break;

    case 'api-products':
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(getProducts(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;

    default:
        http_response_code(404);
        echo '404 — Страница не найдена';
        exit;
}

echo buildPage($page, $data);
