<?php

namespace Rkov\Validator\Types;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\MaxElement;
use Rkov\Validator\Elements\MinElement;

class DoubleType extends Type
{

    protected function getElements(): array
    {
        return [
            new MinElement,
            new MaxElement,
        ];
    }

    public static function isCurrentType(ElementData $elementData): bool
    {
        return gettype($elementData->getResponseByPath()) == 'double';
    }
}