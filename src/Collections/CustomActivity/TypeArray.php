<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\CustomActivity;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\CustomActivity\Type> */
final class TypeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\CustomActivity\Type::class;
}
