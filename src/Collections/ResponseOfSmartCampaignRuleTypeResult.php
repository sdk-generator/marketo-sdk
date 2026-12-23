<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignRules;
use \TypedArray\TypedCollection;

final class ResponseOfSmartCampaignRuleTypeResult extends TypedCollection
{
    protected SmartCampaignRules $type;
}
