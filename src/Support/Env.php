<?php

namespace Synod\Plonker\Support;

class Env
{
    public static function get(string $name)
    {
        return self::value(getenv($name));
    }

    public static function value($value)
    {
        return match ($value) {
            'true' => true,
            'false' => false,
            'null' => null,
            default => $value,
        };
    }
}
