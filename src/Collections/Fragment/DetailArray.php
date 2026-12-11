<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Fragment;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Fragment\DetailDTO> */
final class DetailArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Fragment\DetailDTO::class;
}
