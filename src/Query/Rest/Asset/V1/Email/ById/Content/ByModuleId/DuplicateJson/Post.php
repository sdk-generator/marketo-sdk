<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Email\ById\Content\ByModuleId\DuplicateJson;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public string $name;
}
