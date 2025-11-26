<?php
// index.php acts as the front controller (bootstrap)
require_once __DIR__ . '/app/controller/GameController.php';
$route = $_GET['route'] ?? 'index';
switch ($route){
    case 'game':
        $controller = new GameController();
        $controller->handleRequest();
        break;
    case 'index':
        include __DIR__ . '/index.html';
        break;
    default:
        http_response_code(404);
        echo "Page not found!";
}
