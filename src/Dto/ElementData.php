<?php

namespace Rkov\Validator\Dto;

use Rkov\Validator\Elements\Element;
use Rkov\Validator\Helpers\Arr;
use Rkov\Validator\Validator;
use Rkov\Validator\Path;
use StdClass;

class ElementData
{
    private array $validator;

    private mixed $payload;

    private Path $path;

    public function __construct(mixed $payload, array|Validator $validator, Path $path)
    {
        $this->payload = $payload;
        $this->setValidator($validator);
        $this->path = $path;
    }

    private function setValidator(array|Validator $validator): void
    {
        if ($validator instanceof Validator) {
            $validator = array_merge($validator->element()->toArray(), [
                'type' => $validator->type(),
                'required' => $validator->required(),
            ]);
        }

        $this->validator = $validator;
    }

    public function getPath(): Path
    {
        return $this->path;
    }

    public function getPayload(): mixed
    {
        return $this->payload;
    }

    public function getResponseByPath(): mixed
    {
        return $this->path->getValue($this->payload);
    }

    public function elementExist(Element $element): bool
    {
        return Arr::exist($this->validator, $element->getName());
    }

    public function getElementValue(Element $element)
    {
        return Arr::get($this->validator, $element->getName());
    }

    public function isExistCurrentResponse(): bool
    {
        $default = new StdClass;

        $response = $this->getPath()->getValue($this->getPayload(), $default);

        return $response !== $default;
    }

    public function __clone(): void
    {
        $this->path = clone $this->path;
    }
}