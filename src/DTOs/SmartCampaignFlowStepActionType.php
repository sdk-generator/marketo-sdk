<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\RuleConstraintArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartCampaignFlowStepActionType extends DTO
{
    public RuleConstraintArray $constraints;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;
}
