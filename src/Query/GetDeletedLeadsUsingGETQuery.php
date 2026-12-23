<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class GetDeletedLeadsUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    #[Required]
    public string $nextPageToken;
}
