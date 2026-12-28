<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Customobjects\Schema\ByApiName\DescribeJson;

use \MarketoSDK\Enums\ObjectMetaDataState;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ObjectMetaDataState $state;
}
