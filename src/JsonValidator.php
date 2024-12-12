<?php

namespace Rkov\Validator;

interface JsonValidator
{
    public function type(): string;

    public function required(): callable|bool;

    public function elements(): array;
}