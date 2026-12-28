<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadInputData;
use \TypedArray\TypedCollection;

final class LeadInputDataArray extends TypedCollection
{
    protected LeadInputData $type;
}
