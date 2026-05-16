<?php

namespace Framework;

class Router
{
    protected $routes = [];

    public function __construct()
    {
    }

    public function registerRoute($method, $uri, $action)
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action
        ];
    }

    public function get ($uri, $action)
    {
        $this->registerRoute('GET', $uri, $action);
    }

    public function post ($uri, $action)
    {
        $this->registerRoute('POST', $uri, $action);
    }

    public function put ($uri, $action)
    {
        $this->registerRoute('PUT', $uri, $action);
    }

    public function delete ($uri, $action)
    {
        $this->registerRoute('DELETE', $uri, $action);
    }

    public function route($uri, $method)
    {
        // Remove query string from URI
        $uri = parse_url($uri, PHP_URL_PATH);

        // Remove base path if present (for XAMPP/Laragon subdirectory setup)
        $possibleBasePaths = ['/WS03/Public', '/Public'];
        foreach ($possibleBasePaths as $basePath) {
            if (str_starts_with($uri, $basePath)) {
                $uri = substr($uri, strlen($basePath));
                break;
            }
        }

        // Default to '/' if empty
        $uri = $uri ?: '/';

        // Split URI into segments
        $uriSegments = explode('/', trim($uri, '/'));

        // Find matching route
        foreach ($this->routes as $route) {
            // Split route URI into segments
            $routeSegments = explode('/', trim($route['uri'], '/'));

            // Check if segment counts match and method matches
            $match = count($uriSegments) === count($routeSegments) && 
                     strtoupper($route['method']) === strtoupper($method);

            if ($match) {
                $params = [];

                // Loop through segments to check for matches and extract params
                for ($i = 0; $i < count($uriSegments); $i++) {
                    // If route segment doesn't match URI segment and is not a parameter
                    if ($routeSegments[$i] !== $uriSegments[$i] && !preg_match('/\{(.+?)\}/', $routeSegments[$i])) {
                        $match = false;
                        break;
                    }

                    // Check for params and add to params array
                    if (preg_match('/\{(.+?)\}/', $routeSegments[$i], $matches)) {
                        $params[$matches[1]] = $uriSegments[$i];
                    }
                }

                if ($match) {
                    // Extract controller and method from action
                    [$controller, $controllerMethod] = explode('@', $route['action']);
                    
                    // Build full controller class name
                    $controller = "App\\Controllers\\{$controller}";
                    
                    // Instantiate controller and call method with params
                    $controllerInstance = new $controller();
                    $controllerInstance->$controllerMethod($params);
                    return;
                }
            }
        }

        // No route found, show 404
        $this->error(404);
    }

    public function error($httpCode = 404)
    {
        http_response_code($httpCode);
        \App\Controllers\ErrorController::notFound();
        exit;
    }
}
