<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs;

final class ObjectDependentAsset extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'assetId',
        'assetName',
        'assetType',
    ];

    protected const array VALIDATION = [
        'assetId' => [
            'format' => 'int32',
        ],
    ];

    /**
     * ID of asset
     * Format: int32
     */
    public int $assetId {
        set {
            $this->assigning('assetId', $value);
            $this->assetId = $value;
        }
    }
    /**
     * Name of asset
     */
    public string $assetName;
    /**
     * Type of asset
     */
    public string $assetType;
    /**
     * List of associated fields
     */
    public \TypedArray\StringArray $usedFields;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetId' => is_int($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetName' => is_string($value) ? $this->assetName = $value : parent::assignMember($name, $value),
            'assetType' => is_string($value) ? $this->assetType = $value : parent::assignMember($name, $value),
            'usedFields' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->usedFields = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
