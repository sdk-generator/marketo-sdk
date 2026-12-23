<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartCampaign;
use \TypedArray\TypedCollection;

final class ResponseOfSmartCampaignsResult extends TypedCollection
{
    protected SmartCampaign $type;
}
