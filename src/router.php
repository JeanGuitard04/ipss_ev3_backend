<?php
// router.php
class Router {
    private $routes = [];

    public function add($method, $pattern, $handler) {
        $this->routes[] = compact('method', 'pattern', 'handler');
    }

    public function dispatch($method, $uri) {
        foreach ($this->routes as $route) {
            if ($method === $route['method'] && preg_match($route['pattern'], $uri, $params)) {
                array_shift($params); // remove full match
                return call_user_func_array($route['handler'], $params);
            }
        }
        http_response_code(404);
        echo json_encode(['error' => 'Ruta no encontrada']);
    }
}
