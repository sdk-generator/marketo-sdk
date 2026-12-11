<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Activity> */
final class ActivityArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Activity::class;
}
