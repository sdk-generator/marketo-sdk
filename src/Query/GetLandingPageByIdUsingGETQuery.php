<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\LandingPage\IdJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetLandingPageByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
