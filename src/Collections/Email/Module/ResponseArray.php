<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email\Module;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\Module\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\Module\Response::class;
}
