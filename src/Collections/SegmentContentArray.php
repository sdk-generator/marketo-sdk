<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\SegmentContent> */
final class SegmentContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\SegmentContent::class;
}
