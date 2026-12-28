<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Bulk\V1\LeadsJson;

use \MarketoSDK\Enums\QueryFormat;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public QueryFormat $format;

    #[Format('int32')]
    public int $listId;

    public string $lookupField;

    public string $partitionName;
}
