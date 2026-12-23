<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetListMembershipUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public string $nextPageToken;
}
