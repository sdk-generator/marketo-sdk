<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadFieldStatus;
use \TypedArray\TypedCollection;

final class LeadFieldStatusArray extends TypedCollection
{
    protected LeadFieldStatus $type;
}
