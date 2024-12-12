<?php

namespace Rkov\Validator;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\TypeElement;

enum Types: string
{
    case arrayObject = Types\ArrayObjectType::class;

    case array = Types\ArrayType::class;

    case boolean = Types\BooleanType::class;

    case double = Types\DoubleType::class;

    case integer = Types\IntegerType::class;

    case null = Types\NullType::class;

    case object = Types\ObjectType::class;

    case string = Types\StringType::class;


    public static function getType(ElementData $elementData, TypeElement $typeElement): ?Types\Type
    {
        $element = $elementData->getElementValue($typeElement);

        $elementTypes = is_array($element) ? $element : [$element];

        $types = array_filter(
            self::cases(),
            fn(self $typeCase) => in_array($typeCase->name, $elementTypes) || in_array($typeCase, $elementTypes)
        );

        foreach ($types as $jsonType) {
            if ($jsonType->value::isCurrentType($elementData)) {
                return new ($jsonType->value);
            }
        }

        return null;
    }

}
