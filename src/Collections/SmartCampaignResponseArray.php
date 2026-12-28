<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaignResponse;
use \TypedArray\TypedCollection;

final class SmartCampaignResponseArray extends TypedCollection
{
    protected SmartCampaignResponse $type;
}
