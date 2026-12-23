<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \MarketoSDK\Collections\{SmartCampaignRulesFilters, SmartCampaignRulesTriggers};
use \SDKRuntime\Models\DTO;

final class SmartCampaignRules extends DTO
{
    public SmartCampaignRulesFilters $filters;

    public stdClass $predictiveFilters;

    public SmartCampaignRulesTriggers $triggers;
}
