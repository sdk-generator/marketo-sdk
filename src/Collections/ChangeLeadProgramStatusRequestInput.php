<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LeadLookupInputData;
use \TypedArray\TypedCollection;

final class ChangeLeadProgramStatusRequestInput extends TypedCollection
{
    protected LeadLookupInputData $type;
}
