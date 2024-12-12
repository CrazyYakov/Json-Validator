<?php

namespace Rkov\Validator\Helpers;

use StdClass;

class Arr
{
    protected const string SEPARATOR = ".";

    public static function get(array $array, string $key, mixed $default = null): mixed
    {
        foreach (explode(static::SEPARATOR, $key) as $segment) {
            if (is_array($array) && array_key_exists($segment, $array)) {
                $array = $array[$segment];

                continue;
            }

            return $default;
        }

        return $array;
    }

    public static function set(array &$array, string $key, mixed $value): void
    {
        $temp = &$array;

        foreach (explode(static::SEPARATOR, $key) as $segment) {
            $temp = &$temp[$segment];
        }

        $temp = $value;

        unset($temp);
    }

    public static function exist(array $array, string $key): bool
    {
        $default = new StdClass;

        $value = static::get($array, $key, $default);

        return $value !== $default;
    }
}