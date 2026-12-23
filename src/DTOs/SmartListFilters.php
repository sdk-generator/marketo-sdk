<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartListFiltersConditions;
use \MarketoSDK\Enums\SmartListFiltersRuleType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartListFilters extends DTO
{
    public SmartListFiltersConditions $conditions;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public string $operator;

    #[Required]
    public SmartListFiltersRuleType $ruleType;

    #[Required, Format('int32')]
    public int $ruleTypeId;
}
