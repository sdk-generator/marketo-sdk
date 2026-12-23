<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CustomActivityType;
use \TypedArray\TypedCollection;

final class ResponseOfCustomActivityTypeResult extends TypedCollection
{
    protected CustomActivityType $type;
}
