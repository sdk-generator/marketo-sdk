<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetEmailDynamicContentUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
