<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartListConditionsArray;
use \MarketoSDK\Enums\FlowStepChoiceRuleRuleType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartListFilters extends DTO
{
    public SmartListConditionsArray $conditions;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public string $operator;

    #[Required]
    public FlowStepChoiceRuleRuleType $ruleType;

    #[Required, Format('int32')]
    public int $ruleTypeId;
}
