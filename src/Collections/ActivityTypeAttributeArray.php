<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ActivityTypeAttribute> */
final class ActivityTypeAttributeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ActivityTypeAttribute::class;
}
