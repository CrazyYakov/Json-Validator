<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Type;

class TypeElement extends Element
{
    protected function isRequired(): bool
    {
        return true;
    }

    protected function isCheck(ElementData $elementData): bool
    {
        return (bool) Type::getType($elementData, $this);
    }

    protected function isTypeElement(mixed $currentElement): bool
    {
        if ($currentElement instanceof Type) {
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