<?php

namespace Synod\Plonker;

use Psr\Container\ContainerInterface;
use Synod\Plonker\Server\FpmServer;
use Synod\Plonker\Server\FrankenPhpServer;
use Synod\Plonker\Server\ReactPhpServer;
use Synod\Plonker\Server\ServerInterface;

class ServerBuilder
{
    private const SERVER_FRANKEN_PHP = 1;

    private const SERVER_REACT_PHP = 2;

    private const SERVER_FPM = 3;

    private int $server = self::SERVER_REACT_PHP;

    private ?ContainerInterface $container = null;

    private ?\Closure $routesBinder = null;

    public static function fromContainer(ContainerInterface $container): ServerBuilder
    {
        $builder = new self();
        $builder->withContainer($container);

        return $builder;
    }

    public function withContainer(ContainerInterface $container): ServerBuilder
    {
        $this->container = $container;

        return $this;
    }

    public function withRoutes(\Closure $binder): ServerBuilder
    {
        $this->routesBinder = $binder;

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

    public function useFpmServer(): ServerBuilder
    {
        $this->server = self::SERVER_FPM;

        return $this;
    }

    public function build(): ServerInterface
    {
        $app = new Application($this->container);

        if ($this->routesBinder) {
            ($this->routesBinder)($app);
        }

        return match ($this->server) {
            self::SERVER_FRANKEN_PHP => new FrankenPhpServer($app),
            self::SERVER_REACT_PHP => new ReactPhpServer($app),
            self::SERVER_FPM => new FpmServer($app),
            default => throw new \InvalidArgumentException("Unknown server '{$this->server}'."),
        };
    }
}
