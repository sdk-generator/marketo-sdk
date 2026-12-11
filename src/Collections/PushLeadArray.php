<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\PushLead> */
final class PushLeadArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\PushLead::class;
}
