<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignUsedByAsset;
use \TypedArray\TypedCollection;

final class SmartCampaignUsedByUsedBy extends TypedCollection
{
    protected SmartCampaignUsedByAsset $type;
}
