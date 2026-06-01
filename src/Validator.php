<?php

namespace Rkov\Validator;

interface Validator
{
    public function type(): string;

    public function required(): callable|bool;

    public function element(): ItemValidator;
}