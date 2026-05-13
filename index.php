<?php
// echo "<h1> Server bezi </h1>";
// phpinfo();
require_once __DIR__ . '/Driver/DatabaseDriverInterface.php';
require_once __DIR__ . '/Cache/CacheInterface.php';
require_once __DIR__ . '/Counter/QueryCounterInterface.php';

require_once __DIR__ . '/Controllers/ProductController.php';
require_once __DIR__ . '/Cache/FileCache.php';
require_once __DIR__ . '/Repository/ProductRepository.php';
require_once __DIR__ . '/Driver/FakeDriver.php';
require_once __DIR__ . '/Counter/FileQueryCounter.php';


use App\Cache\FileCache;
use App\Controller\ProductController;
use App\Counter\FileQueryCounter;
use App\Driver\FakeDriver;
use App\Repository\ProductRepository;


ini_set('display_errors', 1);
error_reporting(E_ALL);


$cacheDir = __DIR__ . '/tmp/cache';
$counterFile = __DIR__ . '/tmp/query_counts.txt';

$reqUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($reqUri, '/'));

/**
 * DI Container - Manual Setup
 * initialize all services and inject their dependencies
 */
$cache = new FileCache($cacheDir);
$driver = new FakeDriver();
$queryCounter = new FileQueryCounter($counterFile);
 $repository = new ProductRepository($driver);

/**
 * Simple Router
 * Maps the Request URI to the Controller action.
 */
if ($reqUri === '/' || $reqUri === '/index.php'){
    echo "<h1> Server bezi </h1>";
    echo "Zkuste: <a href='/product/1'> Product 1</a>";
} elseif ($parts[0] === 'product' && isset($parts[1])) {
    $controller = new ProductController($repository, $cache, $queryCounter);
    header('Content-Type: application/json');
    echo $controller->detail((int)$parts[1]);
} else {
    http_response_code(404);
    echo("<h2> Neco se pokazilp </h2>");
}

