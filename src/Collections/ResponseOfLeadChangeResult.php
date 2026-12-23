<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LeadChange;
use \TypedArray\TypedCollection;

final class ResponseOfLeadChangeResult extends TypedCollection
{
    protected LeadChange $type;
}
