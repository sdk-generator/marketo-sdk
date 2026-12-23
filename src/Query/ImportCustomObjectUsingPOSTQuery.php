<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Bulk\V1\Customobjects\ByApiName\ImportJson\Post\QueryFormat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ImportCustomObjectUsingPOSTQuery extends QueryParams
{
    #[Required]
    public QueryFormat $format;
}
