<?php


require __DIR__ . '/vendor/autoload.php'; 
require_once 'classes.php';           


use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Carbon\Carbon;
use App\Controllers\AboutMeController; 


$log = new Logger('router_log');
$log->pushHandler(new StreamHandler(__DIR__ . '/app.log', Logger::INFO));

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

$log->info("Користувач зайшов на сторінку: " . $path);

if ($path === '/aboutme') {
    $controller = new AboutMeController();
    $controller->index();
    exit(); 
}

$routes = [
    '/'      => 'pages/home.php',
    '/login' => 'pages/login.php',       // <--- Додали кому
    '/aboutme' => 'views/aboutme.php'    // <--- Додали 3-й пункт
];

if (array_key_exists($path, $routes)) {
    $currentFile = $routes[$path];
} else {
    $currentFile = 'pages/404.php';
    $log->warning("Користувач спробував відкрити неіснуючу сторінку: " . $path);
    http_response_code(404); 
}


switch ($path) {
    case '/':
        $pageTitle = 'Головна сторінка';
        break;
    case '/login':
        $pageTitle = 'Вхід / Реєстрація';
        break;
    default:
        $pageTitle = 'Сторінку не знайдено (404)';
        break;
}

$menuItems = [
    '/' => 'Головна',
    '/login' => 'Логін',
    '/aboutme' => 'Про мене' 
];

Carbon::setLocale('uk');
$dateDisplay = Carbon::now()->translatedFormat('l, d F Y'); 

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="/styles/style.css">
    <style>
        .date-badge { font-size: 0.9em; color: #666; float: right; margin-top: 15px;}
    </style>
</head>
<body>

    <header>
        <nav>
            <ul>
                <?php foreach ($menuItems as $url => $label): ?>
                    <li>
                        <a href="<?php echo $url; ?>" 
                           class="<?php echo ($path === $url) ? 'active' : ''; ?>">
                           <?php echo $label; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <span class="date-badge">Сьогодні: <?php echo $dateDisplay; ?></span>
        </nav>
    </header>

    <main>
        <?php
         if (file_exists($currentFile)) {
            require_once $currentFile;
        } else {
            echo "<h1>Помилка: файл сторінки не знайдено!</h1>";
            $log->error("Критична помилка: файл $currentFile відсутній!");
        }
        ?>
    </main>

    <footer>
        <p>&copy; <?php echo Carbon::now()->year; ?> Мій динамічний сайт</p>
    </footer>

</body>
</html>