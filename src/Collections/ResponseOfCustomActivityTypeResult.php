<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\CustomActivityType;
use \TypedArray\TypedCollection;

final class ResponseOfCustomActivityTypeResult extends TypedCollection
{
    protected CustomActivityType $type;
}
