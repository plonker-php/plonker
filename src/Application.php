<?php

namespace Synod\Plonker;

use Fatrbaby\Termite\Path;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;
use Psr\Container\ContainerInterface;
use Synod\Plonker\Config\Repository;
use Synod\Plonker\Http\Exception as HttpException;
use Synod\Plonker\Http\Request;
use Synod\Plonker\Http\Response;
use Wilaak\Http\RadixRouter;

class Application
{
    private RadixRouter $router;

    public function __construct(
        private readonly ContainerInterface $container,
        private readonly Repository $config,
        private readonly string $basePath,
    ) {
        $this->initCoreComponents();
    }

    private function initCoreComponents(): void
    {
        $this->container->set('router', $this->router = new RadixRouter());

        if (!$this->container->has('logger')) {
            $this->container->set('logger', static function () {
                $logger = new Logger('plonker');
                $logger->pushHandler(
                    new StreamHandler(Path::join($this->getBasePath(), 'var/logs/app.log'), Level::Debug)
                );

                return $logger;
            });
        }
    }

    public function isDebug(): bool
    {
        return $this->config->get('debug', false);
    }

    public function isInConsole(): bool
    {
        return \PHP_SAPI === 'cli';
    }

    public function getBasePath(): string
    {
        return $this->basePath;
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

            if ($this->isDebug()) {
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
        return $handler(...$params);
    }
}
