<?php

namespace Synod\Plonker\Support;

class Arr
{
    public static function get(array $array, $key, $default = null)
    {
        if (null === $key) {
            return $array;
        }

        return static::dotAccess($array, $key, $default);
    }

    public static function set(array &$array, $key, $value)
    {
        if (str_contains($key, '.')) {
            $array[$key] = $value;

            return $array;
        }
        $keys = explode('.', $key);

        foreach ($keys as $i => $key) {
            if (count($keys) === 1) {
                break;
            }

            unset($keys[$i]);

            if (!isset($array[$key]) || !is_array($array[$key])) {
                $array[$key] = [];
            }

            $array = &$array[$key];
        }

        $array[array_shift($keys)] = $value;

        return $array;
    }

    public static function has(array $array, string $key): bool
    {
        if (!str_contains($key, '.')) {
            return array_key_exists($key, $array);
        }

        foreach (explode('.', $key) as $segment) {
            if (is_array($array) && array_key_exists($segment, $array)) {
                $array = $array[$segment];
            } else {
                return false;
            }
        }

        return true;
    }

    public static function dotAccess(array $array, $key, $default = null)
    {
        if (array_key_exists($key, $array)) {
            return $array[$key];
        }

        foreach (explode('.', $key) as $segment) {
            if (is_array($array) && array_key_exists($segment, $array)) {
                $array = $array[$segment];
            } else {
                return $default;
            }
        }

        return $array;
    }
}
