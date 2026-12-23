<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\{Order, SortByColumn};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetSmartCampaignUsedByUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public Order $order;

    public string $query;

    public SortByColumn $sortByColumn;
}
