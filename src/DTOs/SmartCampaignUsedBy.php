<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SmartCampaignUsedByAssetArray;
use \SDKRuntime\Models\DTO;

final class SmartCampaignUsedBy extends DTO
{
    public SmartCampaignUsedByAssetArray $usedBy;

    public string $usedByCount;
}
