<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Lp\FormField;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Lp\FormField\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Lp\FormField\Response::class;
}
