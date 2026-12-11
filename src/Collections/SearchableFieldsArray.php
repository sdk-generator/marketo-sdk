<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\TypedArray\StringArray> */
final class SearchableFieldsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \TypedArray\StringArray::class;
}
