<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\FlowStepChoice> */
final class FlowStepChoiceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\FlowStepChoice::class;
}
