<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Program> */
final class ProgramArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Program::class;
}
