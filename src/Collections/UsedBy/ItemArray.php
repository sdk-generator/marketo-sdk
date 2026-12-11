<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\UsedBy;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\UsedBy\ItemDTO> */
final class ItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\UsedBy\ItemDTO::class;
}
