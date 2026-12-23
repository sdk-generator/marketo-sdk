<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignFlowStepTypes;
use \TypedArray\TypedCollection;

final class ResponseOfSmartCampaignFlowStepTypeResult extends TypedCollection
{
    protected SmartCampaignFlowStepTypes $type;
}
