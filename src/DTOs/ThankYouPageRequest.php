<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs;

final class ThankYouPageRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'followupType',
        'followupValue',
        'operator',
        'subjectField',
        'values',
    ];

    /**
     * When true, this is the default rule, and will be applied when a user does not qualify for any of the other rules
     */
    public bool $default;
    /**
     * Type of followup. When set to url, will follow to the url set in followupValue. When set to lp, will follow to the Landing page with the id given in followupValue
     */
    public string $followupType;
    /**
     * Where to follow to on submission. Given as a URL or and Integer depending on followupType
     */
    public string $followupValue;
    /**
     * Operator to evaluate aginst the subject field
     */
    public string $operator;
    /**
     * Field to apply to operator to
     */
    public string $subjectField;
    /**
     * Comma-separated list of values to compare to with the operator
     */
    public \TypedArray\StringArray $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            'followupType' => is_string($value) ? $this->followupType = $value : parent::assignMember($name, $value),
            'followupValue' => is_string($value) ? $this->followupValue = $value : parent::assignMember($name, $value),
            'operator' => is_string($value) ? $this->operator = $value : parent::assignMember($name, $value),
            'subjectField' => is_string($value) ? $this->subjectField = $value : parent::assignMember($name, $value),
            'values' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->values = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
