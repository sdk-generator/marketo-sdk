<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\FormFieldVisibilityRuleResponseRules;
use \SDKRuntime\Models\DTO;

final class FormFieldVisibilityRuleResponse extends DTO
{
    public string $ruleType;

    public FormFieldVisibilityRuleResponseRules $rules;
}
