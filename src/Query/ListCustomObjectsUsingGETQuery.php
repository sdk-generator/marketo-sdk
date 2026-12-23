<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class ListCustomObjectsUsingGETQuery extends QueryParams
{
    public Strings $names;
}
