<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rkov\Validator\Path;
use stdClass;

class PathTest extends TestCase
{
    public function test_createByString()
    {
        $pathString = "elements.0.1";

        $path = new Path($pathString);

        $this->assertEquals(explode('.', $pathString), $path->getPathSegments());

        $this->assertEquals($pathString, (string) $path);
    }

    public function test_createByInt()
    {
        $pathByInt = 0;

        $path = new Path($pathByInt);

        $this->assertEquals([$pathByInt], $path->getPathSegments());
    }

    public function test_createByArray()
    {
        $pathByArray = ['0', 'elements', 1];

        $path = new Path($pathByArray);

        $this->assertEquals($pathByArray, $path->getPathSegments());

        $this->assertEquals(join('.', $pathByArray), (string) $path);
    }

    public function test_createByPath()
    {
        $patchExpected = new Path(['0', 'elements', 1]);

        $path = new Path($patchExpected);

        $this->assertEquals($patchExpected, $path);
    }

    public function test_createByNull()
    {
        $pathByNull = null;

        $path = new Path($pathByNull);

        $this->assertEquals([], $path->getPathSegments());
    }

    public function test_getValue()
    {
        $path = new Path("test.path");

        $value = 'value';

        $array = [
            'test' => [
                'path' => $value,
            ]
        ];

        $actual = $path->getValue($array);

        $this->assertEquals($actual, $value);
    }

    public function test_PathExceptionType()
    {
        $this->expectExceptionMessage('The path must be an array list or a string');

        new Path(new StdClass());
    }

    public function test_PathException()
    {
        $this->expectExceptionMessage('The path must consist of strings or integers');

        new Path([
            'test',
            1,
            new StdClass()
        ]);
    }
}