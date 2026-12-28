<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\ById;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $access_token;
}
