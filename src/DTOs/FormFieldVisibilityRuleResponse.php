<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FormFieldVisibilityRuleResponseRules;
use \SDKRuntime\Models\DTO;

final class FormFieldVisibilityRuleResponse extends DTO
{
    public string $ruleType;

    public FormFieldVisibilityRuleResponseRules $rules;
}
