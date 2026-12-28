<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ById\UsedByJson;

use \MarketoSDK\Enums\Rest\Asset\V1\SmartCampaign\ById\UsedByJson\Get\{QueryOrder, QuerySortByColumn};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public QueryOrder $order;

    public string $query;

    public QuerySortByColumn $sortByColumn;
}
