<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Update\SnippetDynamicContent;

final class Request extends \SDKGenerator\Runtime\DTO
{
    /**
     * Type of dynamic content section
     */
    public \MarketoSDK\Enums\Type\DynamicContentRequestEnum $type;
    /**
     * Value of the dynamic content section
     */
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \MarketoSDK\Enums\Type\DynamicContentRequestEnum::from($value) : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
