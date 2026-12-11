<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Lp\Template;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Lp\Template\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Lp\Template\Response::class;
}
