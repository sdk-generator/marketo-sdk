<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Bulk\V1\LeadsJson\Post\QueryFormat;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class ImportLeadUsingPOSTQuery extends QueryParams
{
    #[Required]
    public QueryFormat $format;

    #[Format('int32')]
    public int $listId;

    public string $lookupField;

    public string $partitionName;
}
