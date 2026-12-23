<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\V1\Customobjects\Schema\ByApiName\DescribeJson\Get\QueryState;
use \SDKRuntime\Request\QueryParams;

final class DescribeCustomObjectTypeUsingGETQuery extends QueryParams
{
    public QueryState $state;
}
