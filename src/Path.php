<?php

namespace Rkov\Validator;

use Countable;
use Rkov\Validator\Exceptions\PathException;
use Rkov\Validator\Helpers\Arr;

class Path implements Countable
{
    protected const string SEPARATOR = ".";
    /**
     * @var array|string[]
     */
    protected array $pathSegment = [];

    /**
     * @throws PathException
     */
    public function __construct(mixed $path = null)
    {
        $parsePath = match (true) {
            $path instanceof self => $path->getPathSegments(),

            is_string($path) => explode(static::SEPARATOR, $path),

            is_int($path) => [$path],

            is_array($path) && array_is_list($path) => $path,

            is_null($path) => [],

            default => throw new PathException("The path must be an array list or a string.")
        };

        $filterPath = array_filter($parsePath, fn($item) => is_string($item) || is_int($item));

        if (count($parsePath) !== count($filterPath)) {
            throw new PathException("The path must consist of strings or integers.");
        }

        $this->pathSegment = $parsePath;
    }

    public function getPathSegments(): array
    {
        return $this->pathSegment;
    }

    public function __toString()
    {
        return implode(static::SEPARATOR, $this->pathSegment);
    }

    public function getValue(array $array, mixed $default = null): mixed
    {
        if ($this->count()) {
            return Arr::get($array, (string) $this, $default);
        }

        return $array;
    }

    public function back($step = 1): static
    {
        $currentStep = $this->getPathSegments();

        for ($index = 0; $index < abs($step); $index++) {
            array_pop($currentStep);

            if (! $currentStep) {
                break;
            }
        }

        $this->pathSegment = $currentStep;

        return $this;
    }

    public function addPath($path): static
    {
        $this->pathSegment[] = $path;

        return $this;
    }

    public function count(): int
    {
        return count($this->getPathSegments());
    }

    public function isEmpty(): bool
    {
        return $this->count() == 0;
    }
}