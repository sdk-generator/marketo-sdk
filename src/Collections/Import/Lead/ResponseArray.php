<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Import\Lead;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Import\Lead\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Import\Lead\Response::class;
}
