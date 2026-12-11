<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Attribute> */
final class AttributeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Attribute::class;
}
