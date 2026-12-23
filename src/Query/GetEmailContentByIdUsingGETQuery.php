<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Email\ById\ContentJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetEmailContentByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
