<?php

namespace Rkov\Validator\Elements;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;

abstract class Element
{
    public const string POSTFIX = 'element';

    abstract protected function isRequired(): bool;

    abstract protected function getTypes(): array;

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
    private function checkTypeElement(ElementData $elementData): void
    {
        $type = gettype($elementData->getElementValue($this));

        if (in_array($type, $this->getTypes())) {
            return;
        }

        $types = join(', ', $this->getTypes());

        $message = sprintf("The path [%s]: The element [%s] waiting [%s],you type [%s]",
            $elementData->getPath(),
            $this->getName(),
            $types,
            $type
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
