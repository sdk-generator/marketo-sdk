<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Error> */
final class ErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Error::class;
}
