<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Form;

final class ThankYouPageDTO extends \SDKGenerator\Runtime\DTO
{
    public bool $default;
    public string $followupType;
    public \stdClass $followupValue;
    public string $operator;
    public string $subjectField;
    public \TypedArray\StringArray $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            'followupType' => is_string($value) ? $this->followupType = $value : parent::assignMember($name, $value),
            'operator' => is_string($value) ? $this->operator = $value : parent::assignMember($name, $value),
            'subjectField' => is_string($value) ? $this->subjectField = $value : parent::assignMember($name, $value),
            'values' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->values = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
