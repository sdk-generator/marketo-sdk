<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email\Variable;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\Variable\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\Variable\Response::class;
}
