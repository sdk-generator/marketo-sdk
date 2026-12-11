<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\UsageData> */
final class UsageDataArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\UsageData::class;
}
