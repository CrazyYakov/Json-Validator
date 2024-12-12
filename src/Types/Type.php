<?php

namespace Rkov\Validator\Types;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\Element;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;

abstract class Type
{
    public const string POSTFIX = 'Type';

    protected static array $customElement = [];

    abstract protected function getElements(): array;

    abstract public static function isCurrentType(ElementData $elementData): bool;

    /**
     * @throws ElementException
     * @throws ValidateException
     */
    public function isCoincidence(ElementData $elementData): void
    {
        $elements = array_merge($this->getElements(), static::$customElement);

        array_map(
            fn(Element $typeElement) => $typeElement->check($elementData),
            $elements
        );
    }

    public static function getName(): string
    {
        $baseClass = basename(str_replace('\\', '/', static::class));

        $name = str_replace(static::POSTFIX, null, $baseClass);

        return lcfirst($name);
    }

    public static function setCustomElement(Element $customElement): void
    {
        static::$customElement[] = $customElement;
    }
}
