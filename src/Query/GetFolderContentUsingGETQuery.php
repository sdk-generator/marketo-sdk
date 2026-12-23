<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\ContentJson\Get\QueryType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class GetFolderContentUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    #[Required]
    public QueryType $type;
}
