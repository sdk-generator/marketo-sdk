<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FlowStepChoiceAttributeArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FlowStepChoice extends DTO
{
    public FlowStepChoiceAttributeArray $attributes;

    #[Required]
    public bool $default;

    #[Required, Format('int32')]
    public int $id;

    public FlowStepChoiceRule $rule;
}
