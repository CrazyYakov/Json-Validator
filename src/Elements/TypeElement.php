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

    protected function isTypeElement(mixed $currentElement): bool
    {
        if ($currentElement instanceof Types) {
            return true;
        }

        return in_array(gettype($currentElement), [
            'string',
            'array',
        ]);
    }

    public function getName(): string
    {
        return 'type';
    }
}