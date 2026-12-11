<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\ResponseOf;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ResponseOf\Role> */
final class RoleArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ResponseOf\Role::class;
}
