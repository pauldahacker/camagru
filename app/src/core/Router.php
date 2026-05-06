<?php

class Router {
    protected $routes = [];

    public static function load($file) {
        $router = new static;
        require $file;
        return $router;
    }
 
    public function define($routes) {
        $this->routes = $routes;
    }

    public function direct($uri) {
        // Normalize the incoming URI by removing the query string
        $path = parse_url($uri, PHP_URL_PATH);
        // Trim leading/trailing slashes so route keys like '' or 'verify' match
        $key = trim($path, '/');
        if ($key === '') {
            $key = '';
        }

        if (array_key_exists($key, $this->routes)) {
            return $this->routes[$key];
        }

        throw new Exception('No route defined for this URI.');
    }
}