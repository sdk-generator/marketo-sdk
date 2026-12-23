<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\SegmentationJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetSegmentationUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
