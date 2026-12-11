<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\ProgramMember;

final class Attribute2 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'dedupeFields',
        'description',
        'fields',
        'name',
        'searchableFields',
        'updatedAt',
    ];

    /**
     * Datetime when created
     */
    public string $createdAt;
    /**
     * List of dedupe fields
     */
    public \TypedArray\StringArray $dedupeFields;
    /**
     * "API Program Member Map"
     */
    public string $description;
    /**
     * Description of searchable fields
     */
    public \MarketoSDK\Collections\Lead\Attribute2Fields2Array $fields;
    /**
     * "API Program Member"
     */
    public string $name;
    /**
     * List of searchable fields
     */
    public \MarketoSDK\Collections\SearchableFieldsArray $searchableFields;
    /**
     * Datetime updated
     */
    public string $updatedAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'dedupeFields' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->dedupeFields = $list : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'fields' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->fields = new \MarketoSDK\Collections\Lead\Attribute2Fields2Array(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Lead\Attribute2Fields2::class)) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'updatedAt' => is_string($value) ? $this->updatedAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
