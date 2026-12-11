<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ListDTO> */
final class ListArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ListDTO::class;
}
