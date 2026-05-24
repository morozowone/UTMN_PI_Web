<?php

/**
 * Записывает строку о текущем HTTP-запросе в лог-файл.
 * При достижении 10 строк архивирует лог и начинает новый.
 */
function writeRequestLog(): void
{
    $logDir  = ROOT . '/storage/logs';
    $logFile = $logDir . '/requests.txt';
    $maxRows = 10;

    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $uri    = $_SERVER['REQUEST_URI']    ?? '/';
    $entry  = date('d.m.Y H:i:s') . " [{$method}] {$uri}" . PHP_EOL;

    // Ротация: если накопилось maxRows строк — архивируем
    if (file_exists($logFile)) {
        $lineCount = count(file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        if ($lineCount >= $maxRows) {
            $idx = 0;
            while (file_exists("$logDir/requests_$idx.txt")) {
                $idx++;
            }
            rename($logFile, "$logDir/requests_$idx.txt");
        }
    }

    file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

/**
 * Универсальная отладочная запись в файл (поддерживает массивы/объекты).
 */
function debugLog(mixed $data, string $tag = ''): void
{
    if (is_array($data) || is_object($data)) {
        $data = print_r($data, true);
    }

    $suffix  = $tag ? '_' . $tag : '';
    $logPath = $_SERVER['DOCUMENT_ROOT'] . "/_log/debug{$suffix}.log";
    $content = '=== ' . date('d.m.Y H:i:s') . " ===\n" . $data . "\n\n";

    $dir = dirname($logPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    file_put_contents($logPath, $content, FILE_APPEND | LOCK_EX);
}
