<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Lead;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Lead\Attribute2Fields> */
final class Attribute2FieldsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Lead\Attribute2Fields::class;
}
