<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Attribute;
use \TypedArray\TypedCollection;

final class LeadChangeAttributes extends TypedCollection
{
    protected Attribute $type;
}
