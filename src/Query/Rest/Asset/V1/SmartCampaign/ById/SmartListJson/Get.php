<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ById\SmartListJson;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $includeRules;
}
