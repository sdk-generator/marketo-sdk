<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AddSmartCampaignFlowStepUsingPOSTBody extends DTO
{
    #[Required]
    public string $activityType;

    #[Required, Format('int32')]
    public int $index;
}
