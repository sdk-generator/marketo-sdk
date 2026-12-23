<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LeadInputData;
use \TypedArray\TypedCollection;

final class ListOperationRequestInput extends TypedCollection
{
    protected LeadInputData $type;
}
