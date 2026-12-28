<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\SmartList\ById\Rule;

use \SDKRuntime\Request\UriParams;

final class RuleIdJson extends UriParams
{
    public int $id;

    public int $ruleId;
}
