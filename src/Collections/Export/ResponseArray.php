<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Export;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Export\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Export\Response::class;
}
