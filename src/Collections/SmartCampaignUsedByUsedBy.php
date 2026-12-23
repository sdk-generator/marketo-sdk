<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\SmartCampaignUsedByAsset;
use \TypedArray\TypedCollection;

final class SmartCampaignUsedByUsedBy extends TypedCollection
{
    protected SmartCampaignUsedByAsset $type;
}
