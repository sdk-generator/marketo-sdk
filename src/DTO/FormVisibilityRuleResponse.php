<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\FormVisibilityRuleResponseRules;
use \SDKRuntime\Models\DTO;

final class FormVisibilityRuleResponse extends DTO
{
    public string $formFieldId;

    public string $ruleType;

    public FormVisibilityRuleResponseRules $rules;
}
