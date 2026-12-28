<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\CustomobjectsJson;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $names;
}
