<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignResponse;
use \TypedArray\TypedCollection;

final class ResponseOfSmartCampaignResponseResult extends TypedCollection
{
    protected SmartCampaignResponse $type;
}
