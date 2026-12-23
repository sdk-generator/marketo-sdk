<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\SmartListFilters;
use \TypedArray\TypedCollection;

final class SmartListRulesTriggers extends TypedCollection
{
    protected SmartListFilters $type;
}
