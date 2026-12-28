<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FormVisibilityRuleDTOArray;
use \SDKRuntime\Models\DTO;

final class FormFieldVisibilityRuleResponse extends DTO
{
    public string $ruleType;

    public FormVisibilityRuleDTOArray $rules;
}
