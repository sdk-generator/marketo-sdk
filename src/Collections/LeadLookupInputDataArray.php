<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadLookupInputData;
use \TypedArray\TypedCollection;

final class LeadLookupInputDataArray extends TypedCollection
{
    protected LeadLookupInputData $type;
}
