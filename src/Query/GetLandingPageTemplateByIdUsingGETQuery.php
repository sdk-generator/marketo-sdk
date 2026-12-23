<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\LandingPageTemplate\IdJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetLandingPageTemplateByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
