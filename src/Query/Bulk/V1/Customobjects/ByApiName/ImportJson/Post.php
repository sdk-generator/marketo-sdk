<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Bulk\V1\Customobjects\ByApiName\ImportJson;

use \MarketoSDK\Enums\QueryFormat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public QueryFormat $format;
}
