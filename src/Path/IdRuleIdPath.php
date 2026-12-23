<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IdRuleIdPath extends UriParams
{
    #[Required]
    public int $id;

    #[Required]
    public int $ruleId;
}
