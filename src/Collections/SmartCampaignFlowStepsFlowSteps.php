<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\SmartCampaignFlowStepActionType;
use \TypedArray\TypedCollection;

final class SmartCampaignFlowStepsFlowSteps extends TypedCollection
{
    protected SmartCampaignFlowStepActionType $type;
}
