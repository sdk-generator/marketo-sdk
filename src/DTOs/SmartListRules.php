<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{SmartListRulesFilters, SmartListRulesTriggers};
use \MarketoSDK\Enums\FilterMatchType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SmartListRules extends DTO
{
    public string $filterCustomRuleLogic;

    #[Required]
    public FilterMatchType $filterMatchType;

    #[Required]
    public SmartListRulesFilters $filters;

    #[Required]
    public SmartListRulesTriggers $triggers;
}
