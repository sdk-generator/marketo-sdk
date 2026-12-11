<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\NamedAccountList> */
final class NamedAccountListArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\NamedAccountList::class;
}
