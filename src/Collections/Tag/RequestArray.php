<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Tag;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Tag\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Tag\Request::class;
}
