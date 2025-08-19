<?php
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$routes = [
    '/home' => 'controllers/home.php',
    '/about' => 'controllers/about.php',
    '/contactUs' => 'controllers/contactUs.php',
];

function routerToController($url, $routes)
{
    if (array_key_exists($url, $routes)) {
        require $routes[$url];
    } else {
        abort();
    }
}

function abort($code = 404)
{
    http_response_code($code);
    require "views/{$code}.php";
}

routerToController($url, $routes);
