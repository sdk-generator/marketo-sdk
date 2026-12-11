<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\ResponseOf;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ResponseOf\AllUsers> */
final class AllUsersArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ResponseOf\AllUsers::class;
}
