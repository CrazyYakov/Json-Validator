<?php

namespace Rkov\Validator;

use Rkov\Validator\Dto\ElementData;
use Rkov\Validator\Elements\RequiredElement;
use Rkov\Validator\Elements\TypeElement;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;

class Validate
{

    /**
     * @param array $response
     * @param Validator|array $validator
     * @throws ElementException
     * @throws ValidateException
     */
    public static function make(array $response, Validator|array $validator): void
    {
        static::coincidence($response, $validator, new Path());
    }

    /**
     * @param mixed $response
     * @param Validator|array $validator
     * @param Path $path
     * @throws ElementException
     * @throws ValidateException
     */
    public static function coincidence(mixed $response, Validator|array $validator, Path $path): void
    {
        $elementData = new ElementData($response, $validator, $path);

        (new RequiredElement)->check($elementData);

        if (! static::isExistResponse($elementData)) {
            return;
        }

        ($typeElement = new TypeElement)->check($elementData);

        Types::getType($elementData, $typeElement)->isCoincidence($elementData);
    }

    public static function isExistResponse(ElementData $elementData): bool
    {
        return $elementData->getPath()->isEmpty() || $elementData->isExistCurrentResponse();
    }
}