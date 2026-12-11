<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email\Template;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\Template\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\Template\Response::class;
}
