<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\SmartListConditions;
use \TypedArray\TypedCollection;

final class SmartListFiltersConditions extends TypedCollection
{
    protected SmartListConditions $type;
}
