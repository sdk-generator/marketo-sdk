<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Campaign;
use \TypedArray\TypedCollection;

final class ResponseOfCampaignResult extends TypedCollection
{
    protected Campaign $type;
}
