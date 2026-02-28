<?php
namespace App;

class Router
{
    private string $uri;
    private string $method;
    private array $routes = [];

    public function __construct(string $uri, string $method)
    {
        $this->uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $this->method = $method;
    }

    public function get(string $path, $handler)
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, $handler)
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, $handler)
    {
        $this->routes[] = [$method, $path, $handler];
    }

    public function dispatch()
    {
        foreach ($this->routes as [$method, $path, $handler]) {
            if ($method !== $this->method) {
                continue;
            }

            $regex = '#^' . $path . '$#';
            if (preg_match($regex, $this->uri, $matches)) {
                array_shift($matches);
                if (is_callable($handler)) {
                    call_user_func_array($handler, $matches);
                    return;
                }

                if (is_array($handler) && count($handler) === 2) {
                    [$class, $methodName] = $handler;
                    if (class_exists($class) && method_exists($class, $methodName)) {
                        call_user_func_array([$class, $methodName], $matches);
                        return;
                    }
                }
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}
