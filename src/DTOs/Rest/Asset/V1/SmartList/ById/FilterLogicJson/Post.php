<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\SmartList\ById\FilterLogicJson;

use \MarketoSDK\Enums\Rest\Asset\V1\SmartList\ById\FilterLogicJson\PostMatchType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $customRuleLogic;

    #[Required]
    public PostMatchType $matchType;
}
