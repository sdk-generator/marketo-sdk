<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\SmartList\ById\FilterLogicJson;

use \MarketoSDK\Enums\MatchType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $customRuleLogic;

    #[Required]
    public MatchType $matchType;
}
