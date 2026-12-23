<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\SmartCampaignUsedByUsedBy;
use \SDKRuntime\Models\DTO;

final class SmartCampaignUsedBy extends DTO
{
    public SmartCampaignUsedByUsedBy $usedBy;

    public string $usedByCount;
}
