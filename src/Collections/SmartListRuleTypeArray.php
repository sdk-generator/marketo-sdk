<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartListRuleType;
use \TypedArray\TypedCollection;

final class SmartListRuleTypeArray extends TypedCollection
{
    protected SmartListRuleType $type;
}
