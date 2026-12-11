<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\LandingPage\DynamicContent;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\LandingPage\DynamicContent\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\LandingPage\DynamicContent\Response::class;
}
