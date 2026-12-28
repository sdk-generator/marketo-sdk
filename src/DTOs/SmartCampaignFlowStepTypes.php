<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartCampaignFlowStepTypeArray;
use \SDKRuntime\Models\DTO;

final class SmartCampaignFlowStepTypes extends DTO
{
    public SmartCampaignFlowStepTypeArray $flowStepTypes;
}
