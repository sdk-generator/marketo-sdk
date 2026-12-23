<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\Error;
use \TypedArray\TypedCollection;

final class ResponseOfSmartCampaignResponseWithFlowErrors extends TypedCollection
{
    protected Error $type;
}
