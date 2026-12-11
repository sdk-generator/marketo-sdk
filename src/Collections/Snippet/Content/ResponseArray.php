<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Snippet\Content;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Snippet\Content\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Snippet\Content\Response::class;
}
