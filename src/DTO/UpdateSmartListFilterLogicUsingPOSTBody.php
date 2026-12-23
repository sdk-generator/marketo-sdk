<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Enums\FilterMatchType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateSmartListFilterLogicUsingPOSTBody extends DTO
{
    public string $customRuleLogic;

    #[Required]
    public FilterMatchType $matchType;
}
