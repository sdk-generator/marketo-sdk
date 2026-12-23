<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\FilterType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class BrowseProgramsUsingGETQuery extends QueryParams
{
    public string $earliestUpdatedAt;

    public FilterType $filterType;

    public string $latestUpdatedAt;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;
}
