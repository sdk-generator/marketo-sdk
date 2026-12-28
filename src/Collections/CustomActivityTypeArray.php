<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CustomActivityType;
use \TypedArray\TypedCollection;

final class CustomActivityTypeArray extends TypedCollection
{
    protected CustomActivityType $type;
}
