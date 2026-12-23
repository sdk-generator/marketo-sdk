<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Snippet\ById\DynamicContentJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetDynamicContentUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
