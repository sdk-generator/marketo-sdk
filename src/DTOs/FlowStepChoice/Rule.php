<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\FlowStepChoice;

/**
 * Condition describing when a flow step choice applies
 */
final class Rule extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'ruleTypeId' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Name of the field tested by the condition
     */
    public string $name;
    /**
     * Condition operator, for example 'is', 'is not', 'contains'
     */
    public string $operator;
    /**
     * Type of the condition
     */
    public \MarketoSDK\Enums\RuleType\ChoiceRuleEnum $ruleType;
    /**
     * Id of the activity type or field tested by the condition
     * Format: int32
     */
    public int $ruleTypeId {
        set {
            $this->assigning('ruleTypeId', $value);
            $this->ruleTypeId = $value;
        }
    }
    /**
     * Values the condition matches
     */
    public \TypedArray\StringArray $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'operator' => is_string($value) ? $this->operator = $value : parent::assignMember($name, $value),
            'ruleType' => is_string($value) ? $this->ruleType = \MarketoSDK\Enums\RuleType\ChoiceRuleEnum::from($value) : parent::assignMember($name, $value),
            'ruleTypeId' => is_int($value) ? $this->ruleTypeId = $value : parent::assignMember($name, $value),
            'values' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->values = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
