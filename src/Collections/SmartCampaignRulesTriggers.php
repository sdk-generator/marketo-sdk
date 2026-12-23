<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignRuleType;
use \TypedArray\TypedCollection;

final class SmartCampaignRulesTriggers extends TypedCollection
{
    protected SmartCampaignRuleType $type;
}
