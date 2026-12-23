<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\FlowStepChoiceAttributes;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FlowStepChoice extends DTO
{
    public FlowStepChoiceAttributes $attributes;

    #[Required]
    public bool $default;

    #[Required, Format('int32')]
    public int $id;

    public FlowStepChoiceRule $rule;
}
