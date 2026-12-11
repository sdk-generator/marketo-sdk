<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Bulk\Delete;

/**
 * BulkDeleteRequest
 */
final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'assetIds',
    ];

    /**
     * Set of asset IDs to delete. Maximum 20 per request.
     */
    public \TypedArray\StringArray $assetIds;
    /**
     * If true, deletes assets even if they are referenced by other assets.
     */
    public bool $ignoreUsedBy;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->assetIds = $list : parent::assignMember($name, $value),
            'ignoreUsedBy' => is_bool($value) ? $this->ignoreUsedBy = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
