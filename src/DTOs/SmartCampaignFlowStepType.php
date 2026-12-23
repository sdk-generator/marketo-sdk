<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartCampaignFlowStepTypeConstraints;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartCampaignFlowStepType extends DTO
{
    public SmartCampaignFlowStepTypeConstraints $constraints;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;
}
