<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadChange;
use \TypedArray\TypedCollection;

final class LeadChangeArray extends TypedCollection
{
    protected LeadChange $type;
}
