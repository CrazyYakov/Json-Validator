<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rkov\Validator\Elements\Element;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;
use Rkov\Validator\Types\NullType;
use Rkov\Validator\Validate;

class ElementTest extends TestCase
{
    public function test_addElement()
    {
        $this->expectNotToPerformAssertions();

        $element = $this->createMock(Element::class);
        $element->method('isRequired')->willReturn(true);
        $element->method('getTypes')->willReturn(['string']);
        $element->method('isCheck')->willReturn(true);
        $element->method('getName')->willReturn('test');

        NullType::setCustomElement($element);
    }

    /**
     * @throws ValidateException
     */
    public function test_checkErrorType()
    {
        $this->expectException(ElementException::class);

        $element = $this->createMock(Element::class);
        $element->method('check')->willThrowException(new ElementException);

        NullType::setCustomElement($element);

        $response = [
            'value' => null
        ];

        $validator = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'value' => [
                    'type' => 'null',
                    'required' => true,
                ]
            ]
        ];

        Validate::make($response, $validator);
    }
}