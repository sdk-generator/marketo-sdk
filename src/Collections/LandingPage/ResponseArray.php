<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\LandingPage;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\LandingPage\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\LandingPage\Response::class;
}
