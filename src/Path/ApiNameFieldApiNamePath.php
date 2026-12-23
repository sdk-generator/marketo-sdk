<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ApiNameFieldApiNamePath extends UriParams
{
    #[Required]
    public string $apiName;

    #[Required]
    public string $fieldApiName;
}
