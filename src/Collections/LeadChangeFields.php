<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadChangeField;
use \TypedArray\TypedCollection;

final class LeadChangeFields extends TypedCollection
{
    protected LeadChangeField $type;
}
