<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Update;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Update\LeadField> */
final class LeadFieldArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Update\LeadField::class;
}
