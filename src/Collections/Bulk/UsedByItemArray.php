<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Bulk;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Bulk\UsedByItemDTO> */
final class UsedByItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Bulk\UsedByItemDTO::class;
}
