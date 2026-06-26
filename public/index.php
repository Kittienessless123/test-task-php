<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Server\App\Http\Controller\AuthController;
use Server\App\Http\Controller\UserController;
use Server\App\Core\Http\Request;
use Server\App\Core\Exceptions\HttpException;

if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

session_start();

$request = new Request();
$action = $request->get('action', 'list');
$authController = new AuthController();
$publicActions = ['login'];

if (!AuthController::isLoggedIn() && !in_array($action, $publicActions)) {
    $authController->showLoginForm();
    exit;
}

$userController = new UserController();

try {
    switch ($action) {
        case 'login':
            $authController->login($request);
            break;
        case 'logout':
            $authController->logout();
            break;
        case 'list':
            $userController->list();
            break;
        case 'view':
            $id = $request->get('id');
            $userController->view($id);
            break;
        case 'create':
            $userController->create();
            break;
        case 'store':
            $userController->store();
            break;
        case 'edit':
            $id = $request->get('id');
            $userController->edit($id);
            break;
        case 'update':
            $id = $request->get('id');
            $userController->update($id);
            break;
        case 'delete':
            $id = $request->get('id');
            $userController->delete($id);
            break;
            
        default:
            throw new HttpException(
                HttpException::NOT_FOUND,
                "Action '{$action}' not found"
            );
    }
} catch (HttpException $e) {
    http_response_code($e->getCode());
    
    $code = $e->getCode();
    $message = $e->getMessage();
    require_once __DIR__ . '/../server/resources/templates/error.php';
} catch (\Exception $e) {
    http_response_code(500);
    $code = 500;
    $message = 'Internal Server Error';
    $description = 'An unexpected error occurred. Please try again later.';
    require_once __DIR__ . '/../server/resources/templates/error.php';
}