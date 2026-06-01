<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;

class MinElement extends Element
{
    protected function isRequired(): bool
    {
        return false;
    }

    protected function isCheck(ElementData $elementData): bool
    {
        $configs = $elementData->getElementValue($this);

        $needle = $elementData->getResponseByPath();

        return (! ($needle !== null)) || $needle >= $configs;
    }

    protected function isTypeElement(mixed $currentElement): bool
    {
        return in_array(gettype($currentElement), [
            'integer',
            'float'
        ]);
    }

    public function getName(): string
    {
        return 'min';
    }
}