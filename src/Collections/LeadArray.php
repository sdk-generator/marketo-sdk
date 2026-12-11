<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Lead> */
final class LeadArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Lead::class;
}
