<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Customobjects\SchemaJson;

use \MarketoSDK\Collections\Strings;
use \MarketoSDK\Enums\ObjectMetaDataState;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $names;

    public ObjectMetaDataState $state;
}
