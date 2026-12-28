<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartListFiltersArray;
use \MarketoSDK\Enums\SmartListRulesFilterMatchType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SmartListRules extends DTO
{
    public string $filterCustomRuleLogic;

    #[Required]
    public SmartListRulesFilterMatchType $filterMatchType;

    #[Required]
    public SmartListFiltersArray $filters;

    #[Required]
    public SmartListFiltersArray $triggers;
}
