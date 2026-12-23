<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CustomActivityTypeAttribute;
use \TypedArray\TypedCollection;

final class CustomActivityTypeAttributeRequestAttributes extends TypedCollection
{
    protected CustomActivityTypeAttribute $type;
}
