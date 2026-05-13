<?php
class Router {
    private array $routes = [];

    public function get(string $path, string $controller, string $method): void {
        $this->routes['GET'][$path] = ['controller' => $controller, 'method' => $method];
    }

    public function post(string $path, string $controller, string $method): void {
        $this->routes['POST'][$path] = ['controller' => $controller, 'method' => $method];
    }

    public function dispatch(string $uri, string $httpMethod): void {
        // Strip query string
        $uri = strtok($uri, '?');
        // Remove base path
        $basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
        $uri = substr($uri, strlen($basePath)) ?: '/';
        $uri = '/' . trim($uri, '/');
        if ($uri === '') $uri = '/';

        $routes = $this->routes[$httpMethod] ?? [];

        // Exact match first
        if (isset($routes[$uri])) {
            $this->callRoute($routes[$uri], []);
            return;
        }

        // Pattern match with parameters
        foreach ($routes as $route => $handler) {
            $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $this->callRoute($handler, $matches);
                return;
            }
        }

        // 404
        http_response_code(404);
        $viewFile = __DIR__ . '/../app/views/errors/404.php';
        if (file_exists($viewFile)) require $viewFile;
        else echo '<h1>404 – Page introuvable</h1>';
    }

    private function callRoute(array $handler, array $params): void {
        $controllerName = $handler['controller'];
        $methodName     = $handler['method'];
        $controllerFile = __DIR__ . "/../app/controllers/{$controllerName}.php";

        if (!file_exists($controllerFile)) {
            die("Controller not found: $controllerName");
        }
        require_once $controllerFile;
        $controller = new $controllerName();
        call_user_func_array([$controller, $methodName], $params);
    }
}
