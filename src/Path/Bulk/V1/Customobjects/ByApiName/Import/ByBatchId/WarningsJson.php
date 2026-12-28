<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class WarningsJson extends UriParams
{
    public string $apiName;

    #[Format('int32')]
    public int $batchId;
}
