<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FormFieldVisibilityRequestRules;
use \MarketoSDK\Enums\RuleType2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormFieldVisibilityRequest extends DTO
{
    #[Required]
    public RuleType2 $ruleType;

    #[Required]
    public FormFieldVisibilityRequestRules $rules;
}
