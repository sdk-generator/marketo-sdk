<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ActivityTypeAttribute;
use \TypedArray\TypedCollection;

final class ActivityTypeAttributeArray extends TypedCollection
{
    protected ActivityTypeAttribute $type;
}
