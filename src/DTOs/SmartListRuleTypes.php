<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \MarketoSDK\Collections\SmartListRuleTypesFilters;
use \SDKRuntime\Models\DTO;

final class SmartListRuleTypes extends DTO
{
    public SmartListRuleTypesFilters $filters;

    public stdClass $predictiveFilters;
}
