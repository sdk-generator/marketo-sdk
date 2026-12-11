<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Add;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Add\CustomObjectTypeField> */
final class CustomObjectTypeFieldArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Add\CustomObjectTypeField::class;
}
