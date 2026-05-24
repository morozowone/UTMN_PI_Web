<?php
$links = [
    'home'    => 'Главная',
    'catalog' => 'Каталог',
    'gallery' => 'Галерея',
    'reports' => 'Отчёты',
    'about'   => 'О нас',
];

$current = $_GET['page'] ?? 'home';
?>
<?php foreach ($links as $key => $label): ?>
    <a class="nav-link<?= $current === $key ? ' nav-link--active' : '' ?>"
       href="/?page=<?= $key ?>">
        <?= htmlspecialchars($label) ?>
    </a>
<?php endforeach; ?>
