<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Email\ById\FullContentJson\Get\{QueryStatus, QueryType};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetEmailFullContentUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $leadId;

    public QueryStatus $status;

    public QueryType $type;
}
