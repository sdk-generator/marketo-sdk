<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Snippet\IdJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetSnippetByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
