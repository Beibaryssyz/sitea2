<?
$dt = time();
$page = $_SERVER['REQUEST_URI'];
$ref = $_SERVER['HTTP_REFERER'] ?? '';
$path = $dt . '|' . $page . '|' . $ref . PHP_EOL;

file_put_contents (
    __DIR__ . '/../log/' . PATH_LOG,
    $path,
    FILE_APPEND | LOCK_EX
    );