<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\LandingPage\Variable;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\LandingPage\Variable\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\LandingPage\Variable\Response::class;
}
