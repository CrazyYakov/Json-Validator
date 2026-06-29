<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Random\Randomizer;
use Rkov\Validator\Type;
use Rkov\Validator\Validate;

class TypeTest extends TestCase
{

    public function test_int()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'int' => random_int(0, 10)
        ];

        $validate = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'int' => [
                    'type' => 'integer',
                    'required' => true,
                    'min' => 0,
                    'max' => 10
                ]
            ],
        ];

        Validate::make($response, $validate);
    }

    public function test_string()
    {
        $this->expectNotToPerformAssertions();

        $arr = ['string', 'str'];

        $response = [
            'string' => $arr[array_rand($arr)]
        ];

        $validate = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'string' => [
                    'type' => 'string',
                    'required' => true,
                    'enum' => [
                        'string',
                        'str'
                    ]
                ]
            ],
        ];

        Validate::make($response, $validate);
    }

    public function test_double()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'double' => (new Randomizer())->getFloat(0.0, 10.0),
        ];

        $validate = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'double' => [
                    'type' => 'double',
                    'required' => true,
                ]
            ],
        ];

        Validate::make($response, $validate);
    }

    public function test_boolean()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'boolean' => true,
        ];

        $validate = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'boolean' => [
                    'type' => 'boolean',
                    'required' => true,
                ],
            ],
        ];

        Validate::make($response, $validate);
    }

    public function test_array()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'array' => [
                1,
                2,
                3,
                'string'
            ],
        ];

        $validate = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'array' => [
                    'type' => 'array',
                    'required' => true,
                    'items' => [
                        'type' => ['string', 'integer'],
                        'required' => true,
                        'enum' => [
                            'string'
                        ],
                        'min' => 1,
                        'max' => 3
                    ]
                ]
            ],
        ];

        Validate::make($response, $validate);
    }

    public function test_object()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'object' => [
                'foo' => 'bar',
            ],
        ];

        $validator = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'object' => [
                    'type' => 'object',
                    'required' => true,
                    'properties' => [
                        'foo' => [
                            'type' => 'string',
                            'required' => true,
                        ],
                        'bar' => [
                            'type' => 'string',
                            'required' => false
                        ]
                    ]
                ],
            ]
        ];

        Validate::make($response, $validator);
    }

    public function test_arrayObject()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'arrayObject' => [
                'foo' => 1,
                'bar' => 2
            ],
        ];

        $validator = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'arrayObject' => [
                    'type' => 'arrayObject',
                    'required' => true,
                    'items' => [
                        'type' => 'integer',
                        'required' => true
                    ]
                ],
            ]
        ];

        Validate::make($response, $validator);
    }

    public function test_null()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'null' => null
        ];

        $validator = [
            'type' => 'object',
            'required' => true,
            'properties' => [
                'null' => [
                    'type' => 'null',
                    'required' => true,
                ]
            ]
        ];

        Validate::make($response, $validator);
    }

    public function test_enumValue()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            'null' => null
        ];

        $validator = [
            'type' => Type::OBJECT,
            'required' => true,
            'properties' => [
                'null' => [
                    'type' => Type::NULL,
                    'required' => true,
                ]
            ]
        ];

        Validate::make($response, $validator);
    }

    public function test_base_array()
    {
        $this->expectNotToPerformAssertions();

        $response = [
            1,2,3,4,5
        ];

        $validator = [
            'type' => Type::ARRAY,
            'required' => true,
            'items' => [
                'type' => 'integer',
                'required' => true,
                'min' => 1,
                'max' => 5
            ]
        ];

        Validate::make($response, $validator);
    }
}