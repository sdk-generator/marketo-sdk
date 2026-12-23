<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Snippet\ById\ContentJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetSnippetContentByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
