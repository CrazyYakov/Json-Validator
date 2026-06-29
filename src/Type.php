<?php

namespace Rkov\Validator;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\TypeElement;

enum Type: string
{
    case ARRAY_OBJECT = 'arrayObject';

    case ARRAY = 'array';

    case BOOLEAN = 'boolean';

    case DOUBLE = 'double';

    case INTEGER = 'integer';

    case NULL = 'null';

    case OBJECT = 'object';

    case STRING = 'string';

    /**
     * @return class-string<Types\Type>
     */
    private function getClass(): string
    {
        return match ($this) {
            self::ARRAY_OBJECT => Types\ArrayObjectType::class,
            self::ARRAY => Types\ArrayType::class,
            self::BOOLEAN => Types\BooleanType::class,
            self::DOUBLE => Types\DoubleType::class,
            self::INTEGER => Types\IntegerType::class,
            self::NULL => Types\NullType::class,
            self::OBJECT => Types\ObjectType::class,
            self::STRING => Types\StringType::class,
        };
    }

    /**
     * @return Type[]
     */
    private static function typesFromElement(array|string|Type $elementValue): array
    {
        $elementTypes = is_array($elementValue) ? $elementValue : [$elementValue];

        $result = [];

        foreach ($elementTypes as $elementType) {
            if ($elementType instanceof Type) {
                $result[] = $elementType;

                continue;
            }

            if (is_string($elementType) && $type = Type::tryFrom($elementType)) {
                $result[] = $type;
            }
        }

        return $result;
    }

    public static function getType(ElementData $elementData, TypeElement $typeElement): ?Types\Type
    {
        $elementValue = $elementData->getElementValue($typeElement);

        foreach (Type::typesFromElement($elementValue) as $type) {
            if ($type->getClass()::isCurrentType($elementData)) {
                return new ($type->getClass());
            }
        }

        return null;
    }
}
