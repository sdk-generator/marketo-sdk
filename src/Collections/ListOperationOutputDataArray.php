<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ListOperationOutputData> */
final class ListOperationOutputDataArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ListOperationOutputData::class;
}
