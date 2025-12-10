<?php

namespace Synod\Plonker;

use Monolog\Logger;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Synod\Plonker\Http\Request;
use Synod\Plonker\Http\Response;
use Wilaak\Http\RadixRouter;

class Application
{
    private RadixRouter $router;

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __construct(private readonly ContainerInterface $container)
    {
        $this->router = $this->container->get('router');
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

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function handle(Request $request): void
    {
        try {
            /** @var Logger $logger */
            $logger = $this->container->get('logger');

            $matched = $this->router->lookup($request->method(), $request->path());

            $logger->debug('handle request', [
                'method' => $request->method(),
                'path' => $request->path(),
                'matched' => $matched,
            ]);

            $response = match ($matched['code']) {
                200 => $matched['handler'](...$matched['params']),
                404 => Response::new(404, 'Not Found'),
                405 => Response::new(405, 'Method Not Allowed'),
                default => Response::new(500, 'Internal Server Error'),
            };

            if ($response instanceof Response) {
                $response->send();
            }
        } catch (\Throwable $throwable) {
            $content = [
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'trace' => $throwable->getTrace(),
            ];

            $headers = [
                'Content-Type' => 'application/json',
            ];

            Response::new(500, json_encode($content, 448), $headers)->send();
        }
    }
}
