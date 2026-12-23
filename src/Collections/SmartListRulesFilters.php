<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartListFilters;
use \TypedArray\TypedCollection;

final class SmartListRulesFilters extends TypedCollection
{
    protected SmartListFilters $type;
}
