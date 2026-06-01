<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;

class EnumElement extends Element
{

    protected function isRequired(): bool
    {
        return false;
    }

    protected function isCheck(ElementData $elementData): bool
    {
        $needle = $elementData->getResponseByPath();
        $config = $elementData->getElementValue($this);

        return in_array($needle, $config);
    }

    protected function isTypeElement(mixed $currentElement): bool
    {
        return in_array(gettype($currentElement), [
            'array'
        ]);
    }

    public function getName(): string
    {
        return 'enum';
    }
}