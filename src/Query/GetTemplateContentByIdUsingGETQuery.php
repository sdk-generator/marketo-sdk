<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\EmailTemplate\ById\Content\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetTemplateContentByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
