<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\FlowStepChoice;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\FlowStepChoice\Attribute> */
final class AttributeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\FlowStepChoice\Attribute::class;
}
