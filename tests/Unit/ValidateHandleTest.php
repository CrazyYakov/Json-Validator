<?php

namespace Tests\Unit;

use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Rkov\Validator\Exceptions\ElementException;
use Rkov\Validator\Exceptions\ValidateException;
use Rkov\Validator\ItemValidator;
use Rkov\Validator\Validator;
use Rkov\Validator\Validate;

class ValidateHandleTest extends TestCase
{
    protected string $type = 'array';
    protected bool $required = true;

    protected ItemValidator $elements;

    protected function setUp(): void
    {
        parent::setUp();

        $this->elements = $this->createMock(ItemValidator::class);

        $this->elements
            ->method('toArray')
            ->willReturn([
                'items' => [
                    'type' => 'integer',
                    'required' => true,
                    'min' => 5,
                    'max' => 10
                ]
            ]);
    }

    public function test_jsonValidateClass()
    {
        $this->expectNotToPerformAssertions();

        Validate::make($this->getResponse(), $this->getJsonValidator());
    }

    public function test_arrayValidate()
    {
        $this->expectNotToPerformAssertions();

        $validator = [
            'type' => $this->type,
            'required' => $this->required,
            'items' => [
                'type' => 'integer',
                'required' => true,
                'min' => 5,
                'max' => 10
            ]
        ];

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

        $missingRequiredValidator = [
            'type' => $this->type,
            'items' => [
                'type' => 'integer',
                'required' => true,
                'min' => 5,
                'max' => 10
            ]
        ];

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
    protected function getJsonValidator(): Validator
    {
        $jsonValidator = $this->createMock(Validator::class);
        $jsonValidator->method('type')->willReturn($this->type);
        $jsonValidator->method('required')->willReturn($this->required);
        $jsonValidator->method('element')->willReturn($this->elements);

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