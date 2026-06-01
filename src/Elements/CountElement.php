<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;

class CountElement extends Element
{

    protected function isRequired(): bool
    {
        return false;
    }

    protected function isCheck(ElementData $elementData): bool
    {
        $element = $elementData->getElementValue($this);

        $countResponse = count($elementData->getResponse());

        if (is_callable($element)) {
            return call_user_func($element, $countResponse);
        }

        return $element == $countResponse;
    }

    protected function isTypeElement(mixed $currentElement): bool
    {
        return is_array($currentElement) || is_callable($currentElement);
    }

    public function getName(): string
    {
        return 'count';
    }
}