<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Email\TemplateContentDTO> */
final class TemplateContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\TemplateContentDTO::class;
}
