<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\UsageData;
use \TypedArray\TypedCollection;

final class ResponseOfUsageDataResult extends TypedCollection
{
    protected UsageData $type;
}
