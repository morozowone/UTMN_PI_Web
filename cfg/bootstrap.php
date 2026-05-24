<?php

define('ROOT',       realpath(__DIR__ . '/..'));
define('VIEWS_DIR',  ROOT . '/views/');
define('LAYOUT_DIR', 'layouts/');

require_once ROOT . '/core/helpers.php';
require_once ROOT . '/core/shop.php';
require_once ROOT . '/core/uploader.php';
require_once ROOT . '/core/logger.php';
require_once ROOT . '/core/docs.php';
