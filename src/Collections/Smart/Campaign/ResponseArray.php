<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Smart\Campaign;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Smart\Campaign\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Smart\Campaign\Response::class;
}
