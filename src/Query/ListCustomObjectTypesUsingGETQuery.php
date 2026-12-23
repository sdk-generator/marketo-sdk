<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Strings;
use \MarketoSDK\Enums\Rest\V1\Customobjects\SchemaJson\Get\QueryState;
use \SDKRuntime\Request\QueryParams;

final class ListCustomObjectTypesUsingGETQuery extends QueryParams
{
    public Strings $names;

    public QueryState $state;
}
