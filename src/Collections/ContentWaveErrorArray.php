<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ContentWaveErrorDTO> */
final class ContentWaveErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ContentWaveErrorDTO::class;
}
