<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TriggerCampaignRequest extends DTO
{
    #[Required]
    public TriggerCampaignData $input;
}
