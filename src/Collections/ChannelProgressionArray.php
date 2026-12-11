<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ChannelProgression> */
final class ChannelProgressionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ChannelProgression::class;
}
