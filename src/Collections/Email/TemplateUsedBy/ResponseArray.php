<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email\TemplateUsedBy;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\TemplateUsedBy\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\TemplateUsedBy\Response::class;
}
