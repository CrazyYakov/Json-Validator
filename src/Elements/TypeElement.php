<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Types;

class TypeElement extends Element
{
    protected function isRequired(): bool
    {
        return true;
    }

    protected function isCheck(ElementData $elementData): bool
    {
        return (bool) Types::getType($elementData, $this);
    }

    protected function getTypes(): array
    {
        return [
            'string',
            'array',
            'object'
        ];
    }

    public function getName(): string
    {
        return 'type';
    }
}