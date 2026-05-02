<?php

namespace core;

use services\Logger;

class Router
{
    private array $routes = [];
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function add(string $method, string $path, string $controller, string $action): void
    {

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch(string $requestUri, string $requestMethod): void
    {
        // Strips url and removes query string
        $uri = parse_url($requestUri, PHP_URL_PATH);

        // Removes /blog-mvc if it exists in the request url
        $uri = preg_replace('#^/blog-mvc#', '', $uri);
        $uri = $uri ?: '/';

        $this->logger->debug("Routing request", [
            'uri' => $uri,
            'method' => $requestMethod
        ]);

        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['path']);


            if ($route['method'] === $requestMethod && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);

                $this->logger->info("Route matched", [
                    'controller' => $route['controller'],
                    'action' => $route['action']
                ]);

                $this->callAction($route['controller'], $route['action'], $matches);
                return;
            }

            $this->logger->warning("Route not found", ['uri' => $uri]);
            http_response_code(400);
            echo "400 - page not found";


        }
    }

    private function convertToRegex(string $path): string
    {
        $pattern = preg_replace('#:([a-zA-Z]+)#', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function callAction(string $controller, string $action, array $parameters)
    {
        $controllerClass = "app\\Controllers\\{$controller}";

        if (!class_exists($controllerClass)) {
            throw new \Exception("Controller {$controllerClass} not found");
        }

        $controllerInstance = new $controllerClass();

        if (!method_exists($controllerInstance, $action)) {
            throw new \Exception("Action {$action} not found in controller {$controllerClass}");
        }

        call_user_func_array([$controllerInstance, $action], $parameters);
    }


}
