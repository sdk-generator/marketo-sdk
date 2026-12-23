<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadFieldStatus;
use \TypedArray\TypedCollection;

final class ResponseOfUpdateLeadFieldResult extends TypedCollection
{
    protected LeadFieldStatus $type;
}
