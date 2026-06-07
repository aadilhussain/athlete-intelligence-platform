<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, callable|array $handler): void
    {
        $this->add('GET', $uri, $handler);
    }

    public function post(string $uri, callable|array $handler): void
    {
        $this->add('POST', $uri, $handler);
    }

    public function put(string $uri, callable|array $handler): void
    {
        $this->add('PUT', $uri, $handler);
    }

    public function delete(string $uri, callable|array $handler): void
    {
        $this->add('DELETE', $uri, $handler);
    }

    public function options(string $uri, callable|array $handler): void
    {
        $this->add('OPTIONS', $uri, $handler);
    }

    public function resolve(Request $request): Response
    {
        if ($request->method() === 'OPTIONS') {
            return Response::empty();
        }

        foreach ($this->routes[$request->method()] ?? [] as $route) {
            $parameters = $this->match($route['uri'], $request->path());

            if ($parameters === null) {
                continue;
            }

            return $this->call($route['handler'], $request, $parameters);
        }

        return Response::json([
            'message' => 'Route not found',
        ], 404);
    }

    private function add(string $method, string $uri, callable|array $handler): void
    {
        $this->routes[$method][] = [
            'uri' => $this->normalizeUri($uri),
            'handler' => $handler,
        ];
    }

    private function call(callable|array $handler, Request $request, array $parameters): Response
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $handler = [new $class(), $method];
        }

        $result = $handler($request, ...array_values($parameters));

        if ($result instanceof Response) {
            return $result;
        }

        return Response::json($result);
    }

    private function match(string $routeUri, string $requestPath): ?array
    {
        $routeSegments = explode('/', trim($routeUri, '/'));
        $pathSegments = explode('/', trim($requestPath, '/'));

        if ($routeSegments === ['']) {
            $routeSegments = [];
        }

        if ($pathSegments === ['']) {
            $pathSegments = [];
        }

        if (count($routeSegments) !== count($pathSegments)) {
            return null;
        }

        $parameters = [];

        foreach ($routeSegments as $index => $segment) {
            if (str_starts_with($segment, '{') && str_ends_with($segment, '}')) {
                $parameters[trim($segment, '{}')] = $pathSegments[$index];
                continue;
            }

            if ($segment !== $pathSegments[$index]) {
                return null;
            }
        }

        return $parameters;
    }

    private function normalizeUri(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        return '/' . trim($path, '/');
    }
}
