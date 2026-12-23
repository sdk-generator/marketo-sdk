<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\ProgramsJson\Get\QueryFilterType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class BrowseProgramsUsingGETQuery extends QueryParams
{
    public string $earliestUpdatedAt;

    public QueryFilterType $filterType;

    public string $latestUpdatedAt;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;
}
