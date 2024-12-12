<?php

namespace Tests\Unit;

use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;
use Rkov\Validator\JsonValidator;
use Rkov\Validator\Validate;

class ValidateHandleTest extends TestCase
{
    protected string $type = 'array';
    protected bool $required = true;

    protected array $elements = [
        'items' => [
            'type' => 'integer',
            'required' => true,
            'min' => 5,
            'max' => 10
        ]
    ];


    public function test_jsonValidateClass()
    {
        $this->expectNotToPerformAssertions();

        Validate::make($this->getResponse(), $this->getJsonValidator());
    }

    public function test_arrayValidate()
    {
        $this->expectNotToPerformAssertions();

        $validator = array_merge($this->elements, [
            'type' => $this->type,
            'required' => $this->required,
        ]);

        Validate::make($this->getResponse(), $validator);
    }

    /**
     * @throws ElementException
     */
    public function test_checkValidateException()
    {
        $this->expectException(ValidateException::class);

        $failValidation = [
            'required' => true,
            'type' => 'string',
        ];

        Validate::make($this->getResponse(), $failValidation);
    }

    /**
     * @throws ValidateException
     */
    public function test_checkElementException()
    {
        $this->expectException(ElementException::class);

        $missingRequiredValidator = array_merge($this->elements, [
            'type' => $this->type,
        ]);

        Validate::make($this->getResponse(), $missingRequiredValidator);
    }

    protected function getResponse(): array
    {
        $response = [];

        for ($index = 0; $index < 5; $index++) {
            $response[] = random_int(5, 10);
        }

        return $response;
    }

    /**
     * @throws Exception
     */
    protected function getJsonValidator(): JsonValidator
    {
        $jsonValidator = $this->createMock(JsonValidator::class);
        $jsonValidator->method('type')->willReturn($this->type);
        $jsonValidator->method('required')->willReturn($this->required);
        $jsonValidator->method('elements')->willReturn($this->elements);

        return $jsonValidator;
    }

    /**
     * @throws ElementException
     * @throws ValidateException
     */
    public function testEmptyResponse()
    {
        $this->expectNotToPerformAssertions();

        $response = [];

        $validator = [
            'type' => 'array',
            'required' => true,
        ];

        Validate::make($response, $validator);

    }
}