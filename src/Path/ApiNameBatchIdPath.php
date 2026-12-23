<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class ApiNameBatchIdPath extends UriParams
{
    #[Required]
    public string $apiName;

    #[Required, Format('int32')]
    public int $batchId;
}
