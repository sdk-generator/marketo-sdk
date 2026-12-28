<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\V1\Customobjects\Schema\ByApiName\ByFieldApiName;

use \SDKRuntime\Request\UriParams;

final class UpdateFieldJson extends UriParams
{
    public string $apiName;

    public string $fieldApiName;
}
