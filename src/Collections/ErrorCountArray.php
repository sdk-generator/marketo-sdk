<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ErrorCount> */
final class ErrorCountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ErrorCount::class;
}
