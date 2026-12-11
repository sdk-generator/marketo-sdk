<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Lead;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Lead\InputData> */
final class InputDataArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Lead\InputData::class;
}
