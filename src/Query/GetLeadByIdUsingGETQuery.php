<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class GetLeadByIdUsingGETQuery extends QueryParams
{
    public Strings $fields;
}
