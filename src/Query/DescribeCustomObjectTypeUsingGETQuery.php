<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\State;
use \SDKRuntime\Request\QueryParams;

final class DescribeCustomObjectTypeUsingGETQuery extends QueryParams
{
    public State $state;
}
