<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Validate;

class RequiredElement extends Element
{
    protected function isRequired(): bool
    {
        return true;
    }

    protected function isCheck(ElementData $elementData): bool
    {
        $element = $elementData->getElementValue($this);

        $element = is_callable($element) ? call_user_func($element, clone $elementData) : $element;

        return (! $element) || Validate::isExistResponse($elementData);
    }


    protected function getTypes(): array
    {
        return [
            'boolean',
            'object'
        ];
    }

    public function getName(): string
    {
        return 'required';
    }
}