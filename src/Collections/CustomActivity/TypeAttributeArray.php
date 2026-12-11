<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\CustomActivity;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\CustomActivity\TypeAttribute> */
final class TypeAttributeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\CustomActivity\TypeAttribute::class;
}
