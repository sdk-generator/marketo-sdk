<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class BatchSizeNextPageTokenStatusQuery extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public string $nextPageToken;

    public Strings $status;
}
