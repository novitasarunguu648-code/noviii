<?php
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';

$router = new Router();
$userController = new UserController();

// Endpoint utama
$router->add('GET', '/api-php-native1/public/api/v1/users', [$userController, 'index']);

// Endpoint detail user
$router->add('GET', '/api-php-native1/public/api/v1/users/{id}', function($params) use ($userController) {
    $userController->show(['id' => $params['id']]);
});

$router->run();
