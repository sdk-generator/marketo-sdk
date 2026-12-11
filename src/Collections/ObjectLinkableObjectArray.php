<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ObjectLinkableObject> */
final class ObjectLinkableObjectArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ObjectLinkableObject::class;
}
