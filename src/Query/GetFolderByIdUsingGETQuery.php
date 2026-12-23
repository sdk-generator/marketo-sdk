<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Folder\IdJson\Get\QueryType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetFolderByIdUsingGETQuery extends QueryParams
{
    #[Required]
    public QueryType $type;
}
