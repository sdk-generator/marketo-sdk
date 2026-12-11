<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\TokenResponse;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\TokenDTO> */
final class TokensCollection extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\TokenDTO::class;
}
