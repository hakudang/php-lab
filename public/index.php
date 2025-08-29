<?php 
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
date_default_timezone_set('Asia/Tokyo');


// // Day1: Arrays / Strings / Dates
// $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/'; // URIを取得
// if ($uri === '/') {
//     echo "<h1> PHP Lab</h1> <p>Go to <a href='/playground'>/playground </a></p>";
//     exit;
// }
// if ($uri === '/playground') {
//     require __DIR__ . '/../app/Playground/Day1.php';
//     exit;
// }
// http_response_code(404);
// echo '404 Not Found';

session_start();
use App\Controllers\ContactController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/'; // URIを取得
if ($uri === '/') {
  echo "<h1>PHP Lab</h1><p>
          <a href='/playground'>Playground</a> ·
          <a href='/contact'>Contact</a>
        </p>";
  exit;
}
if ($uri === '/playground') {
  require __DIR__ . '/../app/Playground/Day1.php';
  exit;
}
if ($uri === '/contact' && $_SERVER['REQUEST_METHOD'] === 'GET') {
  (new ContactController())->show();
  exit;
}                           

if ($uri === '/contact' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  (new ContactController())->submit();
  exit;
}

http_response_code(404);
echo '404';
?>