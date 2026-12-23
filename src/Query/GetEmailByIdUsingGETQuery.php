<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Email\IdJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetEmailByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
