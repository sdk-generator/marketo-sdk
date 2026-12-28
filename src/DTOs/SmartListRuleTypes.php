<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \MarketoSDK\Collections\SmartListRuleTypeArray;
use \SDKRuntime\Models\DTO;

final class SmartListRuleTypes extends DTO
{
    public SmartListRuleTypeArray $filters;

    public stdClass $predictiveFilters;
}
