<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\LandingPageTemplate\ById\ContentJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetLandingPageTemplateContentUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
