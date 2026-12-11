<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ActivityType> */
final class ActivityTypeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ActivityType::class;
}
