<?php

namespace Rkov\Validator\Exceptions;

use Exception;
use Rkov\Validator\Dto\ElementData;

class ValidateException extends Exception
{
    private ElementData $elementData;

    public function getPath(): string
    {
        return $this->elementData->getPath();
    }

    public function getResponse(): array
    {
        return $this->elementData->getResponse();
    }

    public function setElementData(ElementData $elementData): static
    {
        $this->elementData = $elementData;

        return $this;
    }

    public function getElementData(): ElementData
    {
        return $this->elementData;
    }
}