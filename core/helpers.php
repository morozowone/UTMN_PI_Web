<?php

/**
 * Собирает финальный HTML: layout + меню + контент страницы.
 */
function buildPage(string $view, array $data = []): string
{
    return renderView(LAYOUT_DIR . 'base', [
        'title'   => $data['title'] ?? '',
        'nav'     => renderView('nav', $data),
        'content' => renderView($view, $data),
    ]);
}

/**
 * Рендерит шаблон из VIEWS_DIR, делая все ключи $data переменными.
 */
function renderView(string $view, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    include VIEWS_DIR . $view . '.php';
    return ob_get_clean();
}

/**
 * Генерирует миниатюру изображения заданного размера.
 * Возвращает true при успехе или строку с ошибкой.
 */
function makeThumbnail(string $src, string $dest, int $w, int $h): bool|string
{
    $meta = @getimagesize($src);
    if (!$meta) {
        return 'Не удалось прочитать изображение.';
    }

    [$origW, $origH, $type] = $meta;

    $source = match ($type) {
        IMAGETYPE_JPEG => imagecreatefromjpeg($src),
        IMAGETYPE_PNG  => imagecreatefrompng($src),
        IMAGETYPE_GIF  => imagecreatefromgif($src),
        IMAGETYPE_WEBP => imagecreatefromwebp($src),
        default        => null,
    };

    if (!$source) {
        return 'Неподдерживаемый формат изображения.';
    }

    $canvas = imagecreatetruecolor($w, $h);

    if ($type === IMAGETYPE_PNG) {
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
    }

    imagecopyresampled($canvas, $source, 0, 0, 0, 0, $w, $h, $origW, $origH);

    $ok = match ($type) {
        IMAGETYPE_JPEG => imagejpeg($canvas, $dest, 88),
        IMAGETYPE_PNG  => imagepng($canvas, $dest),
        IMAGETYPE_GIF  => imagegif($canvas, $dest),
        IMAGETYPE_WEBP => imagewebp($canvas, $dest),
        default        => false,
    };

    imagedestroy($canvas);
    imagedestroy($source);

    return $ok ?: 'Ошибка при сохранении миниатюры.';
}

/**
 * Отдаёт изображение по абсолютному пути с проверкой безопасности.
 */
function serveImage(string $path): void
{
    if (!file_exists($path) || !is_file($path)) {
        http_response_code(404);
        exit('Изображение не найдено.');
    }

    $real    = realpath($path);
    $allowed = realpath(ROOT . '/images');

    if ($real === false || !str_starts_with($real, $allowed)) {
        http_response_code(403);
        exit('Доступ запрещён.');
    }

    $mime = mime_content_type($real);
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($real));
    readfile($real);
    exit;
}
