<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignFlowStepActionType;
use \TypedArray\TypedCollection;

final class SmartCampaignFlowStepActionTypeArray extends TypedCollection
{
    protected SmartCampaignFlowStepActionType $type;
}
