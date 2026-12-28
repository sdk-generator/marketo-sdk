<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{InputLeadArray, TokenArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TriggerCampaignData extends DTO
{
    #[Required]
    public InputLeadArray $leads;

    public TokenArray $tokens;
}
