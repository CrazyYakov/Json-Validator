<?php

namespace Rkov\Validator\Types;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\EnumElement;

class StringType extends Type
{
    protected function getElements(): array
    {
        return [
            new EnumElement,
        ];
    }

    public static function isCurrentType(ElementData $elementData): bool
    {
        return gettype($elementData->getResponseByPath()) == 'string';
    }
}