<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\FlowStep> */
final class FlowStepArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\FlowStep::class;
}
