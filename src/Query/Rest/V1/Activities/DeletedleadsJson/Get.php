<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Activities\DeletedleadsJson;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    #[Required]
    public string $nextPageToken;
}
