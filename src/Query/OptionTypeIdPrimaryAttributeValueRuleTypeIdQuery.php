<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class OptionTypeIdPrimaryAttributeValueRuleTypeIdQuery extends QueryParams
{
    #[Required]
    public string $optionTypeId;

    public string $primaryAttributeValue;

    #[Required]
    public string $ruleTypeId;
}
