<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\PickListDTO;
use \TypedArray\TypedCollection;

final class VisibilityRuleRequestPickListValues extends TypedCollection
{
    protected PickListDTO $type;
}
