<?php

class RouteNotFoundException extends RuntimeException {}

class Router {
    protected $routes = [];

    public static function load($file) {
        $router = new static;
        require_once $file;
        return $router;
    }
 
    public function define($routes) {
        $this->routes = $routes;
    }

    public function direct($uri) {
        // Normalize URI by removing query string
        $path = parse_url($uri, PHP_URL_PATH) ?? '';
        $key = trim($path, '/');
        if (array_key_exists($key, $this->routes)) {
            return $this->routes[$key];
        }
        $parts = explode('/', $key, 3);
        if (count($parts) >= 2 && array_key_exists($parts[0], $this->routes)) {
            $_GET['id'] = $parts[1];
            if (isset($parts[2])) {
                $_GET['action'] = $parts[2];
            }
            return $this->routes[$parts[0]];
        }

        throw new RouteNotFoundException('No route defined for this URI.');
    }
}
