<?php

namespace Rkov\Validator\Types;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\CountElement;
use Rkov\Validator\Elements\ItemsElement;

class ArrayType extends Type
{
    protected function getElements(): array
    {
        return [
            new ItemsElement,
            new CountElement
        ];
    }

    public static function isCurrentType(ElementData $elementData): bool
    {
        $value = $elementData->getResponseByPath();

        return gettype($value) == 'array' && array_is_list($value);
    }
}