<?php
// router.php

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

if ($requestUri === '/login' && $requestMethod === 'GET') {
    require_once __DIR__ . '/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->showLoginForm();
    exit;
}

if ($requestUri === '/login' && $requestMethod === 'POST') {
    require_once __DIR__ . '/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->login();
    exit;
}

// ...rest of your routes here...

require_once __DIR__ . '/controllers/TodoController.php';
require_once __DIR__ . '/controllers/AuthController.php';

// Start session for login logic
session_start();

class Router {
    private $routes = [];

    public function add($method, $pattern, $action) {
        // normalize pattern: trim trailing slash except root
        $pattern = rtrim($pattern, '/');
        if ($pattern === '') {
            $pattern = '/';
        }
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'action' => $action
        ];
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        // Login protection: if trying to access /todos or its children without logged_in
        if (!isset($_SESSION['logged_in']) && strpos($uri, '/todos') === 0) {
            header("Location: /login");
            exit;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            // convert pattern to regex, allowing dynamic {id}
            $pattern = preg_replace('#\{(\w+)\}#', '(?P<\1>[^/]+)', $route['pattern']);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $uri, $matches)) {
                // extract named params
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }
                // action in form Controller@method
                list($controllerName, $methodName) = explode('@', $route['action']);
                $controllerFile = __DIR__ . "/controllers/$controllerName.php";
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controller = new $controllerName();
                    // Call with or without parameter
                    if (!empty($params)) {
                        // assume single param (id) for our case
                        return $controller->$methodName(...array_values($params));
                    } else {
                        return $controller->$methodName();
                    }
                } else {
                    http_response_code(500);
                    echo "Controller file not found";
                    exit;
                }
            }
        }

        // No matching route
        http_response_code(404);
        echo "404 Not Found";
        exit;
    }
}

// Define routes
$router = new Router();

// Auth routes
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login');
$router->add('GET', '/logout', 'AuthController@logout');

// Todo routes
$router->add('GET', '/todos', 'TodoController@index');
$router->add('GET', '/todos/create', 'TodoController@create');
$router->add('POST', '/todos/store', 'TodoController@store');
$router->add('GET', '/todos/edit/{id}', 'TodoController@edit');
$router->add('POST', '/todos/update/{id}', 'TodoController@update');
$router->add('GET', '/todos/delete/{id}', 'TodoController@delete');
$router->add('GET', '/todos/complete/{id}', 'TodoController@complete');
$router->add('GET', '/register', 'AuthController@showRegister');
$router->add('POST', '/register', 'AuthController@register');
$router->add('GET', '/logout', 'AuthController@logout');

$router->dispatch();
