<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\SmartList\ById\RulesJson;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required, Format('int32')]
    public int $index;

    public bool $negative;

    #[Required]
    public string $ruleId;

    public bool $trigger;
}
