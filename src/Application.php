<?php

namespace Synod\Plonker;

use Psr\Container\ContainerInterface;
use Synod\Plonker\Http\Exception as HttpException;
use Synod\Plonker\Http\Request;
use Synod\Plonker\Http\Response;
use Wilaak\Http\RadixRouter;

class Application
{
    private RadixRouter $router;

    public function __construct(
        private readonly ContainerInterface $container,
        private readonly bool $debug = false
    ) {
        $this->container->set('router', $this->router = new RadixRouter());
    }

    public function isDebug(): bool
    {
        return $this->debug;
    }

    public function ddd()
    {

    }

    public function get($route, $callback): self
    {
        $this->router->add('GET', $route, $callback);
        return $this;
    }

    public function post($route, $callback): self
    {
        $this->router->add('POST', $route, $callback);
        return $this;
    }

    public function put($route, $callback): self
    {
        $this->router->add('PUT', $route, $callback);
        return $this;
    }

    public function patch($route, $callback): self
    {
        $this->router->add('PATCH', $route, $callback);
        return $this;
    }

    public function delete($route, $callback): self
    {
        $this->router->add('DELETE', $route, $callback);
        return $this;
    }

    public function handle(Request $request): void
    {
        try {
            $matched = $this->router->lookup($request->getMethod(), $request->getUri());

            $response = match ($matched['code']) {
                200 => $this->runHandler($matched['handler'], $matched['params']),
                404 => new HttpException(404, 'Not Found'),
                405 => new HttpException(405, 'Method Not Allowed'),
                default => new HttpException(500, 'Internal Server Error'),
            };

            if ($response instanceof HttpException) {
                Response::new($response->getCode(), $response->getMessage())->send();
                return;
            }

            if ($response instanceof Response) {
                $response->send();
                return;
            }
        } catch (\Throwable $throwable) {
            $content = [
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
            ];

            if ($this->debug) {
                $content['trace'] = $throwable->getTrace();
            }

            $headers = [
                'Content-Type' => 'application/json',
            ];

            Response::new(500, json_encode($content, 448), $headers)->send();
        }
    }

    private function runHandler($handler, array $params): mixed
    {
        if (is_callable($handler)) {
            return $handler(...$params);
        }

        if (is_string($handler)) {
            if (str_contains($handler, ':')) {
                [$class, $method] = explode(':', $handler);
                return new $class->$method(...$params);
            } elseif (class_exists($handler)) {
                return new $handler(...$params);
            }
        }

        if (is_array($handler)) {
            [$class, $method] = $handler;

            if (class_exists($class)) {
                return new $class->$method(...$params);
            }
        }

        throw new \InvalidArgumentException('Handler is not callable.');
    }
}
