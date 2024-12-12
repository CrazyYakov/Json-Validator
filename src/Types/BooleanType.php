<?php

namespace Rkov\Validator\Types;

use Rkov\Validator\Dto\ElementData;

class BooleanType extends Type
{

    protected function getElements(): array
    {
        return [
        ];
    }

    public static function isCurrentType(ElementData $elementData): bool
    {
        return gettype($elementData->getResponseByPath()) == 'boolean';
    }
}