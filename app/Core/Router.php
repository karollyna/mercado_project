<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function add($method, $uri, $action) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action
        ];
    }

    public function dispatch($method, $uri) {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->match($route['uri'], $uri, $params)) {
                $this->callAction($route['action'], $params);
                return;
            }
        }
        echo "Página não encontrada";
    }

    protected function match($routeUri, $requestUri, &$params) {
        $routeUri = preg_replace('/\{([^\/]+)\}/', '([^\/]+)', $routeUri);
        $routeUri = '#^' . $routeUri . '$#';
        
        if (preg_match($routeUri, $requestUri, $matches)) {
            array_shift($matches);
            $params = $matches;
            return true;
        }

        return false;
    }

    protected function callAction($action, $params) {
        list($controller, $method) = explode('@', $action);
        $controller = "App\\Controllers\\{$controller}";
        
        if (class_exists($controller) && method_exists($controller, $method)) {
            $controllerInstance = new $controller();
            call_user_func_array([$controllerInstance, $method], $params);
        } else {
            echo "Ação não encontrada: {$action}";
        }
    }
}
