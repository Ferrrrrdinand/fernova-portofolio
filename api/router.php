<?php
declare(strict_types=1);

$allowedTargets = [
    'index.php',
    'experience/index.php',
    'achievements/index.php',
    'fernova/index.php',
    'fernova/download.php',
    'fernova/api/store_api.php',
];

$target = (string)($_GET['target'] ?? 'index.php');
if (!in_array($target, $allowedTargets, true)) {
    http_response_code(404);
    exit('Not Found');
}

$rootDir = dirname(__DIR__);
$fullPath = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $target);

if (!file_exists($fullPath)) {
    http_response_code(404);
    exit('Not Found');
}

chdir(dirname($fullPath));
require $fullPath;
