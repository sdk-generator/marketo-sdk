<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class DescribeCustomActivityTypeUsingGETQuery extends QueryParams
{
    public bool $draft;
}
