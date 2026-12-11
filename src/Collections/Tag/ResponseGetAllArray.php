<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Tag;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Tag\ResponseGetAll> */
final class ResponseGetAllArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Tag\ResponseGetAll::class;
}
