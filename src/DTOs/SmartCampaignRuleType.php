<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\RuleConstraintArray;
use \MarketoSDK\Enums\SmartCampaignRuleTypeType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartCampaignRuleType extends DTO
{
    public RuleConstraintArray $constraints;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public SmartCampaignRuleTypeType $type;
}
