<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ObjectLinkableObjectField> */
final class ObjectLinkableObjectFieldArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ObjectLinkableObjectField::class;
}
