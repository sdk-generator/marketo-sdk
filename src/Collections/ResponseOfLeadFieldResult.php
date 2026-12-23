<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LeadField;
use \TypedArray\TypedCollection;

final class ResponseOfLeadFieldResult extends TypedCollection
{
    protected LeadField $type;
}
