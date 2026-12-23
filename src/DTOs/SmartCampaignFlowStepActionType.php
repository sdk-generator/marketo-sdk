<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartCampaignFlowStepActionTypeConstraints;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartCampaignFlowStepActionType extends DTO
{
    public SmartCampaignFlowStepActionTypeConstraints $constraints;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;
}
