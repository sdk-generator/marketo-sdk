<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\SmartList\ById\Rule\ByRuleId\RemoveConstraintJson;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $attributeId;
}
