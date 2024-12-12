<?php

namespace Rkov\Validator\Types;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\PropertiesElement;

class ObjectType extends Type
{
    protected function getElements(): array
    {
        return [
            new PropertiesElement,
        ];
    }

    public static function isCurrentType(ElementData $elementData): bool
    {
        $value = $elementData->getResponseByPath();

        return gettype($value) == 'array' && ! array_is_list($value);
    }
}