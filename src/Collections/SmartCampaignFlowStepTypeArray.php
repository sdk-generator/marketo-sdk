<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignFlowStepType;
use \TypedArray\TypedCollection;

final class SmartCampaignFlowStepTypeArray extends TypedCollection
{
    protected SmartCampaignFlowStepType $type;
}
