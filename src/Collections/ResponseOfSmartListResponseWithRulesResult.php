<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\SmartListResponseWithRules;
use \TypedArray\TypedCollection;

final class ResponseOfSmartListResponseWithRulesResult extends TypedCollection
{
    protected SmartListResponseWithRules $type;
}
