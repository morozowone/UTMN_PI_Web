<?php

function listDocuments(): array
{
    $docDir = ROOT . '/public/doc';
    if (!is_dir($docDir)) {
        return [];
    }
    return array_values(array_diff(scandir($docDir), ['.', '..']));
}
