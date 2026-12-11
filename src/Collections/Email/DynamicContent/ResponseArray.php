<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email\DynamicContent;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\DynamicContent\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\DynamicContent\Response::class;
}
