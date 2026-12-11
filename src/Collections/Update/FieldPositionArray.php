<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Update;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Update\FieldPosition> */
final class FieldPositionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Update\FieldPosition::class;
}
