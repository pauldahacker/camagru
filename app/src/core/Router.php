<?php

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

        throw new Exception('No route defined for this URI.');
    }
}
