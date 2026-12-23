<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartListRuleTypes;
use \TypedArray\TypedCollection;

final class ResponseOfSmartListRuleTypeResult extends TypedCollection
{
    protected SmartListRuleTypes $type;
}
