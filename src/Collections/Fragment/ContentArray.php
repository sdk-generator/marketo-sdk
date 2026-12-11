<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Fragment;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Fragment\ContentDTO> */
final class ContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Fragment\ContentDTO::class;
}
