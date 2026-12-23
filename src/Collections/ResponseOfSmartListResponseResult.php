<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartListResponse;
use \TypedArray\TypedCollection;

final class ResponseOfSmartListResponseResult extends TypedCollection
{
    protected SmartListResponse $type;
}
