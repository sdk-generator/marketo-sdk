<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\SalesPerson> */
final class SalesPersonArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\SalesPerson::class;
}
