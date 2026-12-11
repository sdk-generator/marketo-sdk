<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\LandingPage\Content;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\LandingPage\Content\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\LandingPage\Content\Response::class;
}
