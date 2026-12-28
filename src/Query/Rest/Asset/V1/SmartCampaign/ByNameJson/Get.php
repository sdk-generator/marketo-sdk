<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ByNameJson;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $includeFlowSteps;

    #[Required]
    public string $name;
}
