<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Bulk\UsedBy;

/**
 * BulkUsedByRequest
 */
final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'assetIds',
    ];

    /**
     * Asset IDs to query. Maximum 50 per request.
     */
    public \TypedArray\StringArray $assetIds;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->assetIds = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
