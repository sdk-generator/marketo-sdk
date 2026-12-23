<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetProgramMembershipUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public string $earliestUpdatedAt;

    public string $filterType;

    public Strings $filterValues;

    public string $latestUpdatedAt;

    public string $nextPageToken;
}
