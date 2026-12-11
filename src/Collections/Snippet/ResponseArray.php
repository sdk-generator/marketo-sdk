<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Snippet;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Snippet\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Snippet\Response::class;
}
