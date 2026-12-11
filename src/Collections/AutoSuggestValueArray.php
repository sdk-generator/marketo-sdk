<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\AutoSuggestValue> */
final class AutoSuggestValueArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\AutoSuggestValue::class;
}
