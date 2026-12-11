<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Export\Activity;

final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fields',
        'filter',
    ];

    /**
     * File header field names override (corresponds with REST API name)
     */
    public \MarketoSDK\DTOs\ColumnHeaderNames $columnHeaderNames;
    /**
     * Array of strings containing field values. Used to reduce the number of fields contained in export file. Select one or more of: marketoGUID, leadId, activityDate, activityTypeId, campaignId, primaryAttributeValueId, primaryAttributeValue, actionResult
     */
    public \TypedArray\StringArray $fields;
    /**
     * Record selection criteria. "createdAt" is required, "activityTypeIds", "primaryAttributeValueIds", and "primaryAttributeValues" are optional
     */
    public \MarketoSDK\DTOs\Export\ActivityFilter $filter;
    /**
     * File format to create("CSV", "TSV", "SSV"). Default is "CSV"
     */
    public string $format;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'columnHeaderNames' => $value instanceof \stdClass ? $this->columnHeaderNames = new \MarketoSDK\DTOs\ColumnHeaderNames($value) : parent::assignMember($name, $value),
            'fields' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->fields = $list : parent::assignMember($name, $value),
            'filter' => $value instanceof \stdClass ? $this->filter = new \MarketoSDK\DTOs\Export\ActivityFilter($value) : parent::assignMember($name, $value),
            'format' => is_string($value) ? $this->format = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
