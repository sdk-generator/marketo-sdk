<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Lead;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Lead\LookupInputData> */
final class LookupInputDataArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Lead\LookupInputData::class;
}
