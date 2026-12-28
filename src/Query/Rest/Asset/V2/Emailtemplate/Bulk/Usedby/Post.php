<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\Bulk\Usedby;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public string $access_token;
}
