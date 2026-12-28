<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartCampaignFlowStepActionTypeArray;
use \SDKRuntime\Models\DTO;

final class SmartCampaignFlowSteps extends DTO
{
    public SmartCampaignFlowStepActionTypeArray $flowSteps;
}
