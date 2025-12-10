<?php

namespace Synod\Plonker\Config;

use Synod\Plonker\Support\Arr;

class Repository
{
    public function __construct(private array $items)
    {
    }

    public static function fromArray(array $items): Repository
    {
        return new self($items);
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
}
