<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\DetailDTO> */
final class DetailArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\DetailDTO::class;
}
