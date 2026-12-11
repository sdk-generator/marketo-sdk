<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Warning> */
final class WarningArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Warning::class;
}
