<?php

session_start();

// Автозагрузка классов с учетом структуры папок
spl_autoload_register(function ($className) {
    // Сначала ищем в папке models
    $modelFile = __DIR__ . '/models/' . $className . '.php';
    if (file_exists($modelFile)) {
        require_once $modelFile;
        return;
    }
    
    // Затем в папке controllers
    $controllerFile = __DIR__ . '/controllers/' . $className . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        return;
    }
    
    // Затем в корневой папке
    $rootFile = __DIR__ . '/' . $className . '.php';
    if (file_exists($rootFile)) {
        require_once $rootFile;
        return;
    }
});

// Определение действия из параметра action
$action = $_GET['action'] ?? 'main';

// Маршрутизация
switch ($action) {
    // Auth routes
    case 'login':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLoginForm();
        }
        break;
        
    case 'register':
        $controller = new RegisterController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            $controller->showRegisterForm();
        }
        break;
        
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;
    
    // Event routes
    case 'main':
        $controller = new EventController();
        $controller->index();
        break;
        
    case 'store':
        $controller = new EventController();
        $controller->store();
        break;
        
    case 'current':
        $controller = new EventController();
        $controller->current();
        break;
        
    case 'overdue':
        $controller = new EventController();
        $controller->overdue();
        break;
        
    case 'completed':
        $controller = new EventController();
        $controller->completed();
        break;
        
    case 'by-date':
        $controller = new EventController();
        $controller->byDate();
        break;
        
    case 'select-date':
        $controller = new EventController();
        $controller->showDateForm();
        break;
        
    case 'edit':
        $controller = new EventController();
        $controller->edit();
        break;
        
    case 'update':
        $controller = new EventController();
        $controller->update();
        break;
        
    case 'complete':
        $controller = new EventController();
        $controller->complete();
        break;
        
    case 'delete':
        $controller = new EventController();
        $controller->delete();
        break;
        
    default:
        header('Location: /index.php?action=main');
        break;
}