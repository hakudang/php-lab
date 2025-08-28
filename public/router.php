<?php
$path = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_file($path)) {
    return false; // 実際のファイルが存在する場合、そのまま返す
}
require __DIR__ . '/index.php';
