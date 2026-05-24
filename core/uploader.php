<?php

/**
 * Принимает $_FILES-массив одного файла, валидирует и сохраняет его.
 * Возвращает строку с результатом операции.
 */
function savePhoto(array $file): string
{
    // Сначала проверяем код ошибки загрузки
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMap = [
            UPLOAD_ERR_INI_SIZE   => 'Файл превышает лимит сервера.',
            UPLOAD_ERR_FORM_SIZE  => 'Файл превышает лимит формы.',
            UPLOAD_ERR_PARTIAL    => 'Файл загружен только частично.',
            UPLOAD_ERR_NO_FILE    => 'Файл не выбран.',
        ];
        return $errorMap[$file['error']] ?? 'Неизвестная ошибка загрузки.';
    }

    // Проверяем MIME-тип через finfo, а не из $_FILES (безопаснее)
    $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $detectedMime = mime_content_type($file['tmp_name']);

    if (!in_array($detectedMime, $allowedMime, true)) {
        return 'Недопустимый тип файла. Разрешены: JPEG, PNG, GIF, WEBP.';
    }

    // Ограничение по размеру — 10 МБ
    if ($file['size'] > 10 * 1024 * 1024) {
        return 'Файл слишком большой. Максимум — 10 МБ.';
    }

    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $newName = uniqid('photo_', true) . '.' . $ext;

    $bigDir   = ROOT . '/images/big/';
    $smallDir = ROOT . '/images/small/';

    foreach ([$bigDir, $smallDir] as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    $bigPath = $bigDir . $newName;
    if (!move_uploaded_file($file['tmp_name'], $bigPath)) {
        return 'Не удалось переместить файл на сервер.';
    }

    $thumbResult = makeThumbnail($bigPath, $smallDir . $newName, 300, 300);
    if ($thumbResult !== true) {
        unlink($bigPath);
        return $thumbResult;
    }

    return 'Фото успешно загружено!';
}
