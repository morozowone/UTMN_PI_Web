<?php

if (!isset($pdo)) {
    require_once __DIR__ . '/db.php';
}

/**
 * Загружает все категории одним запросом и строит дерево в памяти.
 * Возвращает HTML-строку готового меню.
 */
function buildCategoryTree(PDO $pdo): string
{
    $stmt = $pdo->query("SELECT id, title, parent_id FROM categories ORDER BY id");
    $rows = $stmt->fetchAll();

    // Индексируем по id и группируем детей
    $nodes    = [];
    $children = [];

    foreach ($rows as $row) {
        $nodes[$row['id']] = $row;
        $children[(int) $row['parent_id']][] = $row['id'];
    }

    // Рендерим рекурсивно начиная с корневых (parent_id = 0 после приведения NULL)
    return renderNodes($nodes, $children, 0);
}

function renderNodes(array $nodes, array $children, int $parentId): string
{
    if (empty($children[$parentId])) {
        return '';
    }

    $html = '';
    foreach ($children[$parentId] as $id) {
        $node        = $nodes[$id];
        $label       = htmlspecialchars($node['title'], ENT_QUOTES, 'UTF-8');
        $hasKids     = !empty($children[$id]);

        if ($hasKids) {
            $html .= '<div class="node node--expandable node--open" data-branch>'
                   . '<div class="node__row">'
                   . '<img class="node__toggle" src="img/chevron-down.png" alt="" data-toggle>'
                   . '<img class="node__icon"   src="img/folder.png"       alt="папка">'
                   . "<span class=\"node__label\">$label</span>"
                   . '</div>'
                   . '<div class="node__children">'
                   . renderNodes($nodes, $children, $id)
                   . '</div>'
                   . '</div>';
        } else {
            $html .= '<div class="node">'
                   . '<div class="node__row">'
                   . '<img class="node__icon" src="img/folder.png" alt="папка">'
                   . "<span class=\"node__label\">$label</span>"
                   . '</div>'
                   . '</div>';
        }
    }

    return $html;
}
