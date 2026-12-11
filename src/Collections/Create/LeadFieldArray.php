<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Create;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Create\LeadField> */
final class LeadFieldArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Create\LeadField::class;
}
