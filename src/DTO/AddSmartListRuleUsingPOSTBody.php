<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AddSmartListRuleUsingPOSTBody extends DTO
{
    #[Required, Format('int32')]
    public int $index;

    public bool $negative;

    #[Required]
    public string $ruleId;

    public bool $trigger;
}
