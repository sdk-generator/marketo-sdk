<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \MarketoSDK\Collections\SmartCampaignRuleTypeArray;
use \SDKRuntime\Models\DTO;

final class SmartCampaignRules extends DTO
{
    public SmartCampaignRuleTypeArray $filters;

    public stdClass $predictiveFilters;

    public SmartCampaignRuleTypeArray $triggers;
}
