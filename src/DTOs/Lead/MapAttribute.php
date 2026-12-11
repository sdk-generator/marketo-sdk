<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Lead;

final class MapAttribute extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    /**
     * Name of the attribute
     */
    public string $name;
    /**
     * Whether the attribute is read only
     * Example: false
     */
    public bool $readOnly;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'readOnly' => is_bool($value) ? $this->readOnly = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
