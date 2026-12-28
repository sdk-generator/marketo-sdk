<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Bulk\V1\Program\Members\Import\ByBatchId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class WarningsJson extends UriParams
{
    #[Format('int32')]
    public int $batchId;
}
