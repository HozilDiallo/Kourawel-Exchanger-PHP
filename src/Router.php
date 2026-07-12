<?php

class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][] = ['path' => $path, 'handler' => $handler];
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][] = ['path' => $path, 'handler' => $handler];
    }

    public function put(string $path, callable|array $handler): void
    {
        $this->routes['PUT'][] = ['path' => $path, 'handler' => $handler];
    }

    public function delete(string $path, callable|array $handler): void
    {
        $this->routes['DELETE'][] = ['path' => $path, 'handler' => $handler];
    }

    public function dispatch(): void
    {
        $method = strtoupper($_POST['_method'] ?? $_SERVER['REQUEST_METHOD']);
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri    = rtrim($uri, '/') ?: '/';

        if (!isset($this->routes[$method])) {
            $this->send404();
            return;
        }

        foreach ($this->routes[$method] as $route) {
            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $handler = $route['handler'];

                if (is_array($handler)) {
                    [$class, $method] = $handler;
                    $controller = new $class();
                    call_user_func_array([$controller, $method], $params);
                } else {
                    call_user_func_array($handler, $params);
                }
                return;
            }
        }

        $this->send404();
    }

    private function send404(): void
    {
        http_response_code(404);
        view('errors.404');
    }
}
