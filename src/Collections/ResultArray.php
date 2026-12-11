<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\stdClass> */
final class ResultArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \stdClass::class;
}
