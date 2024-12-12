<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rkov\Validator\Helpers\Arr;

class ArrTest extends TestCase
{
    public function test_arrGet()
    {
        $value = 'value';

        $array = [
            'test' => [
                'path' => $value
            ]
        ];

        $key = 'test.path';

        $actual = Arr::get($array, $key);

        $this->assertEquals($value, $actual);
    }


    public function test_arrGetEmpty()
    {
        $array = [
            'test' => [
                'path' => 'value'
            ]
        ];

        $key = '';

        $actual = Arr::get($array, $key);

        $this->assertNull($actual);
    }

    public function test_set()
    {
        $array = [];

        $key = 'test.path';

        $value = 'value';

        Arr::set($array, $key, $value);

        $this->assertEquals($array, [
            'test' => [
                'path' => 'value'
            ]
        ]);
    }

    public function test_exist()
    {
        $array = [
            'test' => [
                'path' => 'value'
            ]
        ];

        $key = 'test.path';

        $actual = Arr::exist($array, $key);

        $this->assertTrue($actual);

        $key = 'fail.key';

        $actual = Arr::exist($array, $key);

        $this->assertFalse($actual);
    }
}