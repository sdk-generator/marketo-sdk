<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\LandingPage\ById\VariablesJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetVariablesUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
