<?php
namespace App\Core;

class Router {
    
    private $routes = [];
    
    /**
     * Register GET route
     */
    public function get($path, $controller, $method) {
        $this->addRoute('GET', $path, $controller, $method);
    }
    
    /**
     * Register POST route
     */
    public function post($path, $controller, $method) {
        $this->addRoute('POST', $path, $controller, $method);
    }
    
    /**
     * Add route to routes array
     */
    private function addRoute($httpMethod, $path, $controller, $method) {
        $this->routes[$httpMethod][$path] = [
            'controller' => $controller,
            'method' => $method
        ];
    }
    
    /**
     * Dispatch the request to appropriate controller
     */
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_GET['url'] ?? '';
        $requestUri = strtolower(trim($requestUri, '/'));
        
        // Check if route exists
        if (isset($this->routes[$requestMethod][$requestUri])) {
            $route = $this->routes[$requestMethod][$requestUri];
            
            // Build full controller class name
            // Note we are pointing to the Controllers folder here
            $controllerClass = "App\\Controllers\\" . $route['controller'];
            $methodName = $route['method'];
            
            // Check if controller exists
            if (!class_exists($controllerClass, true)) {
                $this->notFound();
                return;
            }
            
            // Create controller and call method
            $controller = new $controllerClass();
            
            if (!method_exists($controller, $methodName)) {
                $this->notFound();
                return;
            }
            
            $controller->$methodName();
            
        } else {
            $this->notFound();
        }
    }
    
    /**
     * Handle 404 errors
     */
    private function notFound() {
        http_response_code(404);
        require VIEW_PATH . 'errors/404.php';
        exit;
    }
}