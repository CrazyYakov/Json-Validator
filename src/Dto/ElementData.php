<?php

namespace Rkov\Validator\Dto;

use Rkov\Validator\Elements\Element;
use Rkov\Validator\Helpers\Arr;
use Rkov\Validator\JsonValidator;
use Rkov\Validator\Path;
use StdClass;

class ElementData
{
    private array $validator;

    private mixed $response;

    private Path $path;

    public function __construct(mixed $response, array|JsonValidator $validator, Path $path)
    {
        $this->response = $response;
        $this->setValidator($validator);
        $this->path = $path;
    }

    private function setValidator(array|JsonValidator $validator): void
    {
        if ($validator instanceof JsonValidator) {
            $validator = array_merge($validator->elements(), [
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

    public function getResponse(): mixed
    {
        return $this->response;
    }

    public function getResponseByPath(): mixed
    {
        return $this->path->getValue($this->response);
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

        $response = $this->getPath()->getValue($this->getResponse(), $default);

        return $response !== $default;
    }

    public function __clone(): void
    {
        $this->path = clone $this->path;
    }
}