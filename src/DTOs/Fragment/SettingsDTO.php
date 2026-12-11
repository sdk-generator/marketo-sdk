<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Fragment;

/**
 * FragmentSettingsDTO
 */
final class SettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fragmentType',
        'supportedChannels',
    ];

    public string $fragmentSubType;
    public string $fragmentType;
    public \TypedArray\StringArray $supportedChannels;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fragmentSubType' => is_string($value) ? $this->fragmentSubType = $value : parent::assignMember($name, $value),
            'fragmentType' => is_string($value) ? $this->fragmentType = $value : parent::assignMember($name, $value),
            'supportedChannels' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->supportedChannels = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
