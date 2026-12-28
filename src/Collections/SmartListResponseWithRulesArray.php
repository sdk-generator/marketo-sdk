<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SmartListResponseWithRules;
use \TypedArray\TypedCollection;

final class SmartListResponseWithRulesArray extends TypedCollection
{
    protected SmartListResponseWithRules $type;
}
