<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Costs> */
final class CostsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Costs::class;
}
