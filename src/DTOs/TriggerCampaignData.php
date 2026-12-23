<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{TriggerCampaignDataLeads, TriggerCampaignDataTokens};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TriggerCampaignData extends DTO
{
    #[Required]
    public TriggerCampaignDataLeads $leads;

    public TriggerCampaignDataTokens $tokens;
}
