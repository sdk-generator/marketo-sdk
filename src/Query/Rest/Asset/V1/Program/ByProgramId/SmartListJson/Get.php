<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Program\ByProgramId\SmartListJson;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $includeRules;
}
