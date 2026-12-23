<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\SmartCampaignFlowSteps;
use \TypedArray\TypedCollection;

final class ResponseOfSmartCampaignFlowStepActionTypeResult extends TypedCollection
{
    protected SmartCampaignFlowSteps $type;
}
