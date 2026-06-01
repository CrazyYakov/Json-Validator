<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;
use Rkov\Validator\Validate;

class PropertiesElement extends Element
{

    protected function isRequired(): bool
    {
        return false;
    }

    /**
     * @throws ElementException|ValidateException
     */
    protected function isCheck(ElementData $elementData): bool
    {
        foreach ($elementData->getElementValue($this) as $key => $validator) {
            $elementData->getPath()->addPath($key);

            Validate::coincidence($elementData->getResponse(), $validator, $elementData->getPath());

            $elementData->getPath()->back();
        }

        return true;
    }

    protected function isTypeElement(mixed $currentElement): bool
    {
        return gettype($currentElement) == 'array';
    }

    public function getName(): string
    {
        return 'properties';
    }
}