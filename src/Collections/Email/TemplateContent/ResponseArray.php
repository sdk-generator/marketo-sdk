<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email\TemplateContent;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\TemplateContent\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\TemplateContent\Response::class;
}
