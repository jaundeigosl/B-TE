<?php

require_once __DIR__ . "/config.php";

$base = BASE_PATH;

$routes = [
    "/" => "/pages/home/index.php",
    "/servicios" => "/pages/services/index.php",
    "/contacto" => "/pages/contact/index.php",
    "/nosotros" => "/pages/about_us/index.php"
];

$uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$clean_url = str_replace($base, "", $uri);

if($clean_url == ""){
    $clean_url = "/";
}

if(array_key_exists($clean_url,$routes)){
    require_once __DIR__ . $routes[$clean_url];
}else{
    http_response_code(404);
}