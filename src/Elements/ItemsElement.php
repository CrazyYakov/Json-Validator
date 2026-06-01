<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;
use Rkov\Validator\Validate;

class ItemsElement extends Element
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
        foreach ($elementData->getResponseByPath() as $indexItem => $item) {
            $elementData->getPath()->addPath($indexItem);

            Validate::coincidence(
                $elementData->getResponse(),
                $elementData->getElementValue($this),
                $elementData->getPath()
            );

            $elementData->getPath()->back();
        }

        return true;
    }

    protected function isTypeElement(mixed $currentElement): bool
    {
        return in_array(gettype($currentElement), [
            'array'
        ]);
    }

    public function getName(): string
    {
        return 'items';
    }
}