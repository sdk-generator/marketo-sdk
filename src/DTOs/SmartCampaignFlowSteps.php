<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartCampaignFlowStepsFlowSteps;
use \SDKRuntime\Models\DTO;

final class SmartCampaignFlowSteps extends DTO
{
    public SmartCampaignFlowStepsFlowSteps $flowSteps;
}
