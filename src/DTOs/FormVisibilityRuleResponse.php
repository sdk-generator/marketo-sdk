<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FormVisibilityRuleDTOArray;
use \SDKRuntime\Models\DTO;

final class FormVisibilityRuleResponse extends DTO
{
    public string $formFieldId;

    public string $ruleType;

    public FormVisibilityRuleDTOArray $rules;
}
