<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Import\CustomObject;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Import\CustomObject\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Import\CustomObject\Response::class;
}
