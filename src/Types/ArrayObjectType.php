<?php

namespace Rkov\Validator\Types;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\CountElement;
use Rkov\Validator\Elements\ItemsElement;
use Rkov\Validator\Elements\TypeElement;
use Rkov\Validator\Types;

class ArrayObjectType extends Type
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
        return gettype($elementData->getResponseByPath()) == 'array'
            && $elementData->getElementValue(new TypeElement()) == Types::arrayObject->name;
    }
}