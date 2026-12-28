<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ById\AutoSuggestJson;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $optionTypeId;

    public string $primaryAttributeValue;

    #[Required]
    public string $ruleTypeId;
}
