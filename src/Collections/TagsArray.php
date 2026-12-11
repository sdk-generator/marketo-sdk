<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Tags> */
final class TagsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Tags::class;
}
