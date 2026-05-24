<?php

define('TEMPLATES_DIR', 'templates/');
define('LAYOUTS_DIR', 'layouts/');

$page = $_GET['page'] ?? 'index';
$params = [];

switch ($page) {
    case 'index':
        $params['title'] = 'Главная';
        break;

    case 'catalog':
        $params['title'] = 'Каталог';
        $params['catalog'] = fetchCatalogItems();
        break;

    case 'about':
        $params['title'] = 'about';
        $params['phone'] = 444333;
        break;

    case 'lesson18':
        $params['title'] = 'Задания';
        $taskId = $_GET['task'] ?? null;
        $params['tasks'] = loadTask($taskId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['text'])) {
            $params['text'] = $_POST['text'];
            $params['translit'] = transliterateText($_POST['text']);
        }
        break;

    case 'apicatalog':
        header('Content-Type: application/json');
        echo json_encode(fetchCatalogItems(), JSON_UNESCAPED_UNICODE);
        exit;

    default:
        http_response_code(404);
        echo "404 — Страница не найдена";
        exit;
}

function fetchCatalogItems(): array {
    return [
        ['name' => 'Яблоко',   'price' => 24, 'image' => 'apple.png'],
        ['name' => 'Банан',    'price' => 1,  'image' => 'banana.png'],
        ['name' => 'Апельсин', 'price' => 12, 'image' => 'orange.png'],
    ];
}

function buildMenu(): array {
    $base = '/engine/';
    return [
        ['title' => 'Главная', 'link' => $base],
        [
            'title' => 'Задания',
            'link'  => $base . '?page=lesson18',
            'children' => [
                ['title' => 'Задание 1', 'link' => $base . '?page=lesson18&task=one'],
                ['title' => 'Задание 2', 'link' => $base . '?page=lesson18&task=two'],
                ['title' => 'Задание 3', 'link' => $base . '?page=lesson18&task=three'],
                ['title' => 'Задание 6', 'link' => $base . '?page=lesson18&task=six'],
            ],
        ],
        ['title' => 'Каталог', 'link' => $base . '?page=catalog'],
        ['title' => 'О нас',   'link' => $base . '?page=about'],
    ];
}

function renderTemplate(string $page, array $params = []): string {
    extract($params);
    ob_start();
    include TEMPLATES_DIR . $page . '.php';
    return ob_get_clean();
}

echo renderTemplate(LAYOUTS_DIR . 'main', [
    'title'   => $params['title'],
    'menu'    => renderTemplate('menu', ['menus' => buildMenu()]),
    'content' => renderTemplate($page, $params),
]);

// ─── Задание 1: do-while, числа 0–10 ───────────────────────────────────────
function buildNumberList(): array {
    $num = 0;
    $rows = [];
    do {
        if ($num === 0) {
            $label = 'ноль';
        } elseif ($num % 2 !== 0) {
            $label = 'нечётное число';
        } else {
            $label = 'чётное число';
        }
        $rows[] = "<p><span class='highlight'>$num</span> – это $label.</p>";
        $num++;
    } while ($num <= 10);
    return $rows;
}

// ─── Задание 2: регионы → города ───────────────────────────────────────────
function buildRegionList(): array {
    $data = [
        'Московская область'    => ['Москва', 'Зеленоград', 'Клин'],
        'Ленинградская область' => ['Санкт-Петербург', 'Всеволожск', 'Павловск', 'Кронштадт'],
        'Рязанская область'     => ['Рязань', 'Касимов', 'Скопин'],
        'Краснодарский край'    => ['Краснодар', 'Сочи', 'Анапа', 'Новороссийск'],
    ];

    $output = [];
    foreach ($data as $region => $cities) {
        $cityList = implode(', ', $cities);
        $output[] = "<p><span class='highlight'>$region:</span><br>$cityList.</p>";
    }
    return $output;
}

// ─── Задание 3: транслитерация ──────────────────────────────────────────────
function transliterateText(string $text): string {
    $map = [
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo',
        'ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m',
        'н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u',
        'ф'=>'f','х'=>'kh','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'shch',
        'ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',
    ];

    $upperMap = array_combine(
        array_map('mb_strtoupper', array_keys($map)),
        array_map('ucfirst', array_values($map))
    );

    return strtr($text, array_merge($map, $upperMap));
}

// ─── Задание 6: только города на «К» ───────────────────────────────────────
function buildFilteredRegionList(): array {
    $data = [
        'Московская область'    => ['Москва', 'Зеленоград', 'Клин'],
        'Ленинградская область' => ['Санкт-Петербург', 'Всеволожск', 'Павловск', 'Кронштадт'],
        'Рязанская область'     => ['Рязань', 'Касимов', 'Скопин'],
        'Краснодарский край'    => ['Краснодар', 'Сочи', 'Анапа', 'Новороссийск'],
    ];

    $output = [];
    foreach ($data as $region => $cities) {
        $filtered = array_filter($cities, fn($city) => mb_substr($city, 0, 1) === 'К');
        if (!empty($filtered)) {
            $output[] = "<p><span class='highlight'>$region:</span><br>" . implode(', ', $filtered) . ".</p>";
        }
    }
    return $output;
}

// ─── Диспетчер задач ────────────────────────────────────────────────────────
function loadTask(?string $taskId): array {
    $isPost = $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['text']);

    switch ($taskId) {
        case 'one':
            return [buildNumberList()];
        case 'two':
            return [buildRegionList()];
        case 'three':
            return $isPost ? [[transliterateText($_POST['text'])]] : [];
        case 'six':
            return [buildFilteredRegionList()];
        default:
            $all = [buildNumberList(), buildRegionList()];
            if ($isPost) {
                $all[] = [transliterateText($_POST['text'])];
            }
            $all[] = buildFilteredRegionList();
            return $all;
    }
}