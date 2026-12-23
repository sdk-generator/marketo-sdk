<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartListRuleTypeConstraints;
use \MarketoSDK\Enums\SmartListRuleTypeType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartListRuleType extends DTO
{
    public SmartListRuleTypeConstraints $constraints;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public SmartListRuleTypeType $type;
}
