<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\ContentDTO> */
final class ContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\ContentDTO::class;
}
