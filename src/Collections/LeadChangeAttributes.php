<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\Attribute;
use \TypedArray\TypedCollection;

final class LeadChangeAttributes extends TypedCollection
{
    protected Attribute $type;
}
