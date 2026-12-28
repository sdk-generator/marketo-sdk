<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \MarketoSDK\Enums\FlowStepChoiceRuleRuleType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class FlowStepChoiceRule extends DTO
{
    public string $name;

    public string $operator;

    public FlowStepChoiceRuleRuleType $ruleType;

    #[Format('int32')]
    public int $ruleTypeId;

    public Strings $values;
}
