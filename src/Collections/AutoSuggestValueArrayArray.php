<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\Collections\AutoSuggestValueArray> */
final class AutoSuggestValueArrayArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\Collections\AutoSuggestValueArray::class;
}
