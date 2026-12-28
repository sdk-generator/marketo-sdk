<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadField;
use \TypedArray\TypedCollection;

final class LeadFieldArray extends TypedCollection
{
    protected LeadField $type;
}
