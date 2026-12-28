<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Bulk\V1\Customobjects\ByApiName\Export\ByExportId;

use \SDKRuntime\Request\UriParams;

final class EnqueueJson extends UriParams
{
    public string $apiName;

    public string $exportId;
}
