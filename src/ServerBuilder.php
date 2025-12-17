<?php

namespace Synod\Plonker;

use Psr\Container\ContainerInterface;
use Synod\Plonker\Config\Repository;
use Synod\Plonker\Server\AbstractServer;
use Synod\Plonker\Server\FrankenPhpServer;
use Synod\Plonker\Server\ReactPhpServer;

class ServerBuilder
{
    private const SERVER_FRANKEN_PHP = 1;

    private const SERVER_REACT_PHP = 2;

    private int $server = self::SERVER_REACT_PHP;

    private ?Application $application = null;

    private ?ContainerInterface $container = null;

    private ?Repository $config = null;

    private ?\Closure $routesHandler = null;

    private ?string $basePath = null;

    public static function configure(string $basePath): ServerBuilder
    {
        $builder = new self();
        $builder->basePath = $basePath;

        return $builder;
    }

    public function withContainer(ContainerInterface $container): ServerBuilder
    {
        $this->container = $container;

        return $this;
    }

    public function withConfigFile(string $config): ServerBuilder
    {
        $this->config = Repository::fromPhpFile($config);

        return $this;
    }

    public function withRoutes(\Closure $binder): ServerBuilder
    {
        $this->routesHandler = $binder;

        return $this;
    }

    public function useFrankenPhpServer(): ServerBuilder
    {
        $this->server = self::SERVER_FRANKEN_PHP;

        return $this;
    }

    public function useReactPhpServer(): ServerBuilder
    {
        $this->server = self::SERVER_REACT_PHP;

        return $this;
    }

    public function build(): ServerBuilder
    {
        $this->application = $app = new Application($this->container, $this->config, $this->basePath);

        if ($this->routesHandler) {
            ($this->routesHandler)($app);
        }

        return $this;
    }

    public function buildServer(): AbstractServer
    {
        $app = $this->application;

        return match ($this->server) {
            self::SERVER_FRANKEN_PHP => new FrankenPhpServer($app),
            self::SERVER_REACT_PHP => new ReactPhpServer($app),
            default => throw new \InvalidArgumentException("Unknown server '{$this->server}'."),
        };
    }

    public function getApplication(): Application
    {
        return $this->application;
    }
}
