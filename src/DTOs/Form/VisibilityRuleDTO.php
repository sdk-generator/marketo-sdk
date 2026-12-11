<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Form;

final class VisibilityRuleDTO extends \SDKGenerator\Runtime\DTO
{
    public string $altLabel;
    public string $operator;
    public \MarketoSDK\Collections\PickListArray $picklistFilterValues;
    public string $subjectField;
    public \TypedArray\StringArray $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'altLabel' => is_string($value) ? $this->altLabel = $value : parent::assignMember($name, $value),
            'operator' => is_string($value) ? $this->operator = $value : parent::assignMember($name, $value),
            'picklistFilterValues' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->picklistFilterValues = new \MarketoSDK\Collections\PickListArray(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\PickListDTO::class)) : parent::assignMember($name, $value),
            'subjectField' => is_string($value) ? $this->subjectField = $value : parent::assignMember($name, $value),
            'values' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->values = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
