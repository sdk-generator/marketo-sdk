<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class IncludeRulesQuery extends QueryParams
{
    public bool $includeRules;
}
