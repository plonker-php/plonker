<?php

namespace Synod\Plonker\Config;

use RuntimeException;
use Synod\Plonker\Support\Arr;

class Repository
{
    public function __construct(private array $items)
    {
    }

    public static function fromPhpFile(string $path): Repository
    {
        if (!file_exists($path)) {
            throw new RuntimeException("Config file {$path} does not exist");
        }

        $items = include $path;

        if (!is_array($items)) {
            throw new RuntimeException("Invalid config file {$path}");
        }

        return self::fromArray($items);
    }

    public static function fromArray(array $items): Repository
    {
        return new self($items);
    }

    public function merge(Repository|array $config): Repository
    {
        if ($config instanceof Repository) {
            $config = $config->all();
        }

        $this->items = array_merge($this->items, $config);

        return $this;
    }

    public function get(string $key, $default = null)
    {
        return Arr::get($this->items, $key, $default);
    }

    public function has(string $key): bool
    {
        return Arr::has($this->items, $key);
    }

    public function set(string $key, $value): array
    {
        return Arr::set($this->items, $key, $value);
    }

    public function all(): array
    {
        return $this->items;
    }
}
