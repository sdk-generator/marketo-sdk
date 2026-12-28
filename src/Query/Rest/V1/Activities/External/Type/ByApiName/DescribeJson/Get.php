<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Activities\External\Type\ByApiName\DescribeJson;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $draft;
}
