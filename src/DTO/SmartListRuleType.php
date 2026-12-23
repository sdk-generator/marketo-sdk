<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\SmartListRuleTypeConstraints;
use \MarketoSDK\Enums\Type11;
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
    public Type11 $type;
}
