<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Delete;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Delete\CustomObjectTypeField> */
final class CustomObjectTypeFieldArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Delete\CustomObjectTypeField::class;
}
