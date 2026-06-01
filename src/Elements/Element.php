<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;

abstract class Element
{
    abstract protected function isRequired(): bool;

    abstract protected function isTypeElement(mixed $currentElement): bool;

    abstract protected function isCheck(ElementData $elementData): bool;

    abstract public function getName(): string;

    /**
     * @throws ElementException
     * @throws ValidateException
     */
    public function check(ElementData $elementData): void
    {
        $this->checkRequiredElement($elementData);

        if (! $elementData->elementExist($this)) {
            return;
        }

        $this->checkTypeElement($elementData);

        if ($this->isCheck($elementData)) {
            return;
        }

        $message = sprintf("Path [%s]: The element [%s] failed verification",
            $elementData->getPath(),
            $this->getName()
        );

        throw (new ValidateException($message))->setElementData($elementData);
    }

    /**
     * @throws ElementException
     */
    protected function checkTypeElement(ElementData $elementData): void
    {
        if ($this->isTypeElement($elementData->getElementValue($this))) {
            return;
        }

        $message = sprintf("The path [%s]: The element [%s] not check element",
            $elementData->getPath(),
            $this->getName(),
        );

        $this->throwElementExceptions($message, $elementData);
    }

    /**
     * @throws ElementException
     */
    protected function checkRequiredElement(ElementData $elementData): void
    {
        if (! $this->isRequired()) {
            return;
        }

        if ($elementData->elementExist($this)) {
            return;
        }

        $path = $elementData->getPath();

        $message = sprintf("The path [%s]: the element [%s] not found", $path, $this->getName());

        $this->throwElementExceptions($message, $elementData);
    }

    /**
     * @throws ElementException
     */
    protected function throwElementExceptions(string $message, ElementData $elementData)
    {
        throw (new ElementException($message))->setElementData($elementData);
    }
}
